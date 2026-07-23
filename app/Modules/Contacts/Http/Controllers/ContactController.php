<?php

namespace App\Modules\Contacts\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Contacts\Models\Contact;
use App\Modules\Contacts\Services\ContactService;
use App\Modules\Contacts\Services\ContactImportService;
use App\Modules\Contacts\Jobs\ProcessContactImportJob;
use App\Modules\Contacts\Http\Requests\StoreContactRequest;
use App\Modules\Contacts\Http\Requests\UpdateContactRequest;
use App\Modules\Contacts\Http\Requests\ImportContactRequest;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        protected ContactService $contactService,
        protected ContactImportService $importService
    ) {}

    /**
     * Display a listing of contacts.
     */
    public function index(Request $request)
    {
        $contacts = $this->contactService->getPaginatedContacts(20, $request->only(['search', 'status']));

        return view('contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Store a newly created contact in storage.
     */
    public function store(StoreContactRequest $request)
    {
        $contact = $this->contactService->createContact($request->validated());

        return redirect()->route('contacts.index')->with('status', 'Contact created successfully!');
    }

    /**
     * Show the form for editing the specified contact.
     */
    public function edit(string $id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(UpdateContactRequest $request, string $id)
    {
        $contact = Contact::findOrFail($id);
        $this->contactService->updateContact($contact, $request->validated());

        return redirect()->route('contacts.index')->with('status', 'Contact updated successfully!');
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::findOrFail($id);
        $this->contactService->deleteContact($contact);

        return redirect()->route('contacts.index')->with('status', 'Contact deleted successfully!');
    }

    /**
     * Import contacts from a CSV file.
     */
    public function import(ImportContactRequest $request)
    {
        $file = $request->file('csv_file');

        if (!$file->isValid()) {
            return back()->withErrors([
                'csv_file' => 'The uploaded file is corrupted or the upload failed. Please upload the file again.',
            ]);
        }

        if ($file->getSize() === 0) {
            return back()->withErrors([
                'csv_file' => 'The uploaded file is empty.',
            ]);
        }

        $path = $file->getPathname();
        $extension = strtolower($file->getClientOriginalExtension() ?: 'csv');
        $userId = auth()->id() ?? 1;

        $rowCount = 0;
        try {
            $reader = \Spatie\SimpleExcel\SimpleExcelReader::create($path, $extension);
            $rowCount = iterator_count($reader->getRows());
        } catch (\Throwable $e) {
            return back()->withErrors([
                'csv_file' => 'Unable to read file: ' . $e->getMessage(),
            ]);
        }

        if ($rowCount === 0) {
            return back()->withErrors([
                'csv_file' => 'The uploaded file contains no rows or data.',
            ]);
        }

        if ($rowCount >= 500) {
            $storedPath = $file->store('imports');
            ProcessContactImportJob::dispatch($storedPath, $userId, $extension);

            return redirect()->route('contacts.index')->with('status', "Your large file ({$rowCount} rows) has been queued for background processing. It will be imported shortly!");
        } else {
            $result = $this->importService->process($path, $userId, $extension);

            if ($result['status'] === 'error') {
                return back()->withErrors(['csv_file' => $result['message']]);
            }

            $msg = "Import finished! Imported: {$result['imported']}, Updated: {$result['updated']}, Skipped: {$result['skipped']}, Failed: {$result['failed']}.";

            if (!empty($result['error_file'])) {
                $msg .= " Download Error Report from storage.";
            }

            return redirect()->route('contacts.index')->with('status', $msg);
        }
    }

    /**
     * Show the form for sending a single message to contact.
     */
    public function messageCreate(Contact $contact)
    {
        $templates = \App\Modules\WhatsApp\Models\WhatsAppTemplate::where('status', 'approved')->get();
        return view('whatsapp.contacts.message', compact('contact', 'templates'));
    }

    /**
     * Send a single message to a contact.
     */
    public function messageStore(Request $request, Contact $contact, \App\Services\WhatsAppService $whatsAppService)
    {
        $request->validate([
            'message_template_id' => 'required|exists:whatsapp_templates,id',
        ]);

        $template = \App\Modules\WhatsApp\Models\WhatsAppTemplate::findOrFail($request->message_template_id);

        $response = $whatsAppService->sendTemplateMessage(
            $contact->phone_number,
            $template->name,
            $template->language
        );

        if (isset($response['messages'])) {
            return redirect()->route('contacts.index')->with('status', "Message sent successfully to {$contact->first_name} {$contact->last_name}!");
        }

        return back()->with('error', 'Failed to send message: ' . ($response['error']['message'] ?? 'Unknown error'));
    }
}
