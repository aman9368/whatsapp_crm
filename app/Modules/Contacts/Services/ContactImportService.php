<?php

namespace App\Modules\Contacts\Services;

use App\Modules\Contacts\Models\Contact;
use Illuminate\Support\Facades\Log;
use Spatie\SimpleExcel\SimpleExcelReader;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Throwable;

class ContactImportService
{
    /**
     * Process the CSV import
     *
     * @param string $filePath Full path to the CSV file
     * @param int $userId ID of the user who initiated the import
     * @param string $extension File extension (csv, xlsx, etc)
     * @return array Telemetry and import statistics
     */
    public function process(string $filePath, int $userId, string $extension = 'csv'): array
    {
        $startTime = microtime(true);
        Log::info("ContactImportService: Started processing file for User ID {$userId}", [
            'file' => $filePath,
        ]);

        $stats = [
            'imported' => 0,
            'updated'  => 0,
            'skipped'  => 0,
            'failed'   => 0,
            'errors'   => [],
        ];

        try {
            $chunkSize = 1000;
            $chunk = [];
            $chunkPhones = [];
            $rowCount = 0;

            SimpleExcelReader::create($filePath, $extension)->getRows()->each(function (array $row) use (&$chunk, &$chunkPhones, &$rowCount, &$stats, $chunkSize) {
                $rowCount++;

                // Trim Data: Remove extra spaces, tabs, and new lines from every field
                $row = array_map(function ($value) {
                    return $value ? trim(preg_replace('/[\s\t\n\r]+/', ' ', (string) $value)) : null;
                }, $row);

                // Find the phone number by matching possible column names
                $rawPhone = $row['Phone'] ?? $row['Phone Number'] ?? $row['phone'] ?? $row['phone_number'] ?? $row['whatsapp'] ?? null;

                if (!$rawPhone) {
                    $values = array_values($row);
                    $rawPhone = $values[0] ?? null;
                }

                if (!$rawPhone) {
                    $stats['failed']++;
                    $stats['errors'][] = [$rowCount, 'Phone number missing'];
                    return; // Skip this row
                }

                // Normalize Phone Number: Never store raw input, keep digits only
                $phone = preg_replace('/[^0-9]/', '', (string) $rawPhone);

                if (empty($phone)) {
                    $stats['failed']++;
                    $stats['errors'][] = [$rowCount, "Invalid phone format: {$rawPhone}"];
                    return; // Skip this row
                }

                // Prevent duplicate processing in the exact same chunk
                if (in_array($phone, $chunkPhones)) {
                    $stats['skipped']++;
                    $stats['errors'][] = [$rowCount, "Duplicate in file: {$phone}"];
                    return; // Skip this row
                }

                $firstName = $row['First Name'] ?? $row['first_name'] ?? $row['name'] ?? $row['Name'] ?? null;
                $lastName = $row['Last Name'] ?? $row['last_name'] ?? null;

                $chunk[] = [
                    'phone_number' => $phone,
                    'first_name'   => $firstName,
                    'last_name'    => $lastName,
                    'is_active'    => true,
                    'is_opted_out' => false,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];

                $chunkPhones[] = $phone;

                // Process chunk
                if (count($chunk) >= $chunkSize) {
                    $this->processChunk($chunk, $chunkPhones, $stats);
                    $chunk = [];
                    $chunkPhones = [];
                }
            });

            // Process remaining rows
            if (!empty($chunk)) {
                $this->processChunk($chunk, $chunkPhones, $stats);
            }

            // Generate error CSV if needed
            $errorFileUrl = null;
            if (!empty($stats['errors'])) {
                $errorFileUrl = $this->generateErrorFile($stats['errors'], $userId);
            }

            $duration = round(microtime(true) - $startTime, 2);
            $memoryUsage = round(memory_get_peak_usage(true) / 1048576, 2); // MB

            Log::info("ContactImportService: Finished processing file for User ID {$userId}", [
                'duration_seconds' => $duration,
                'peak_memory_mb'   => $memoryUsage,
                'total_rows'       => $rowCount,
                'imported'         => $stats['imported'],
                'updated'          => $stats['updated'],
                'skipped'          => $stats['skipped'],
                'failed'           => $stats['failed']
            ]);

            return [
                'status'           => 'success',
                'imported'         => $stats['imported'],
                'updated'          => $stats['updated'],
                'skipped'          => $stats['skipped'],
                'failed'           => $stats['failed'],
                'total_rows'       => $rowCount,
                'duration_seconds' => $duration,
                'error_file'       => $errorFileUrl
            ];
        } catch (Throwable $e) {
            Log::error("ContactImportService: Fatal Error for User ID {$userId}", [
                'file'       => $filePath,
                'message'    => $e->getMessage(),
                'line'       => $e->getLine(),
                'file_throw' => $e->getFile(),
                'trace'      => $e->getTraceAsString()
            ]);

            return [
                'status'  => 'error',
                'message' => 'An unexpected error occurred while processing the import. Please contact support.',
            ];
        }
    }

    /**
     * Process a chunk of contacts using Upsert
     */
    private function processChunk(array $chunk, array $chunkPhones, array &$stats): void
    {
        // Identify existing contacts for telemetry
        $existingPhones = Contact::whereIn('phone_number', $chunkPhones)
            ->pluck('phone_number')
            ->toArray();

        foreach ($chunkPhones as $phone) {
            if (in_array($phone, $existingPhones)) {
                $stats['updated']++;
            } else {
                $stats['imported']++;
            }
        }

        // Bulk Upsert
        Contact::upsert(
            $chunk,
            ['phone_number'],
            ['first_name', 'last_name', 'is_active', 'updated_at']
        );
    }

    /**
     * Generate CSV for errors
     */
    private function generateErrorFile(array $errors, int $userId): string
    {
        $fileName = "imports/import_errors_user_{$userId}_" . time() . ".csv";
        $absolutePath = storage_path('app/public/' . $fileName);

        // Ensure directory exists
        if (!file_exists(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        $writer = SimpleExcelWriter::create($absolutePath);
        $writer->addHeader(['Row', 'Reason']);

        foreach ($errors as $error) {
            $writer->addRow([
                'Row'    => $error[0],
                'Reason' => $error[1],
            ]);
        }

        return asset("storage/{$fileName}");
    }
}
