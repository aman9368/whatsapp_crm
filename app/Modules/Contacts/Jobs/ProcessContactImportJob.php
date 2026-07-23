<?php

namespace App\Modules\Contacts\Jobs;

use App\Modules\Contacts\Services\ContactImportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessContactImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600; // 1 hour timeout for massive files
    public $tries = 1; // Do not retry on failure to prevent duplicate inserts

    protected $filePath;
    protected $userId;
    protected $extension;

    /**
     * Create a new job instance.
     *
     * @param string $filePath The relative path to the file in storage
     * @param int $userId The ID of the user uploading the file
     * @param string $extension The file extension
     */
    public function __construct(string $filePath, int $userId, string $extension = 'csv')
    {
        $this->filePath = $filePath;
        $this->userId = $userId;
        $this->extension = $extension;
    }

    /**
     * Execute the job.
     *
     * @param ContactImportService $importService
     */
    public function handle(ContactImportService $importService): void
    {
        $absolutePath = Storage::path($this->filePath);

        if (!file_exists($absolutePath)) {
            Log::error("ProcessContactImportJob: File not found at {$absolutePath}");
            return;
        }

        try {
            $result = $importService->process($absolutePath, $this->userId, $this->extension);

            Log::info("ProcessContactImportJob: Successfully processed file for User ID {$this->userId}", $result);

        } catch (Throwable $e) {
            Log::error("ProcessContactImportJob: Job failed for User ID {$this->userId}", [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
        } finally {
            if (Storage::exists($this->filePath)) {
                Storage::delete($this->filePath);
            }
        }
    }
}
