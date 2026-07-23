<?php

namespace App\Modules\WhatsApp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Modules\WhatsApp\Models\Message;
use App\Modules\Contacts\Models\Contact;

class WebhookController extends Controller
{
    /**
     * Verify the webhook url during setup in Meta App Dashboard
     */
    public function verifyWebhook(Request $request)
    {
        $verifyToken = config('services.meta.verify_token');

        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode && $token) {
            if ($mode === 'subscribe' && $token === $verifyToken) {
                return response($challenge, 200);
            }
        }

        return response('Forbidden', 403);
    }

    /**
     * Handle incoming webhook events from WhatsApp
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();

        Log::info('Incoming Webhook: ', $payload);

        // --- HARDCODED TEST BLOCK ---
        // $meeting = \App\Modules\Zoom\Models\ZoomMeeting::first();
        // if ($meeting) {
        //     $whatsAppService = app(\App\Modules\WhatsApp\Services\WhatsAppService::class);
        //     $testText = "Hardcoded Test! Zoom Link for \"{$meeting->topic}\":\n\n{$meeting->join_url}";
        //     $whatsAppService->sendTextMessage('919781120117', $testText);
        //     Log::info("Hardcoded Zoom link sent to 919781120117");
        // }
        // --- END HARDCODED TEST BLOCK ---

        if (isset($payload['entry'][0]['changes'][0]['value']['statuses'])) {
            $statuses = $payload['entry'][0]['changes'][0]['value']['statuses'];

            foreach ($statuses as $statusUpdate) {
                $wamid = $statusUpdate['id'];
                $status = $statusUpdate['status']; // sent, delivered, read, failed

                $message = Message::where('wamid', $wamid)->first();

                if ($message) {
                    $message->status = $status;
                    
                    if ($status === 'failed' && isset($statusUpdate['errors'])) {
                        $message->error_reason = json_encode($statusUpdate['errors']);
                        
                        // Check if the user opted out or blocked the number (Error 131048 or 131026)
                        $errorCode = $statusUpdate['errors'][0]['code'] ?? null;
                        if ($errorCode == 131048 || $errorCode == 131026) {
                            $contact = $message->contact;
                            if ($contact) {
                                $contact->status = 'opted_out';
                                $contact->save();
                                Log::info("Contact {$contact->phone_number} opted out due to failure.");
                            }
                        }
                    }

                    $message->save();
                }
                
                Log::info('Status ========>: ', $status);
                // Auto-Responder: If the message was read, trigger the Zoom invite dispatch
                if ($status === 'read') {
                    $invitation = \App\Modules\WhatsApp\Models\MeetingInvitation::where('wamid', $wamid)->first();
                    
                    if ($invitation && $invitation->status === 'pending') {
                        $invitation->status = 'accepted';
                        $invitation->save();

                        // Update participant status if applicable
                        $participant = \App\Modules\Zoom\Models\ZoomParticipant::where('contact_id', $invitation->contact_id)
                            ->where('zoom_meeting_id', $invitation->zoom_meeting_id)
                            ->first();
                        if ($participant) {
                            $participant->status = 'joined';
                            $participant->save();
                        }

                        // Fetch the Zoom Meeting and send the link!
                        $meeting = $invitation->zoomMeeting;
                        if ($meeting && $meeting->join_url) {
                            $contact = $invitation->contact;
                            $whatsAppService = app(\App\Modules\WhatsApp\Services\WhatsAppService::class);
                            
                            $text = "Thanks for reading our invite! As promised, here is your automatic Zoom Meeting Link for \"{$meeting->topic}\":\n\n{$meeting->join_url}\n\nSee you there!";
                            $whatsAppService->sendTextMessage($contact->phone_number, $text);
                            Log::info("Zoom link sent automatically on 'read' receipt to {$contact->phone_number} for meeting {$meeting->id}.");
                        }
                    }
                }
            }
        }

        // Handle incoming messages (e.g. interactive button replies)
        if (isset($payload['entry'][0]['changes'][0]['value']['messages'])) {
            $messages = $payload['entry'][0]['changes'][0]['value']['messages'];
            
            foreach ($messages as $msg) {
                if ($msg['type'] === 'interactive' && isset($msg['interactive']['button_reply'])) {
                    // Check context to match with our dispatched wamid
                    $contextId = $msg['context']['id'] ?? null;
                    if ($contextId) {
                        $invitation = \App\Modules\WhatsApp\Models\MeetingInvitation::where('wamid', $contextId)->first();
                        
                        if ($invitation && $invitation->status === 'pending') {
                            $invitation->status = 'accepted';
                            $invitation->save();

                            // Also update participant status if applicable
                            $participant = \App\Modules\Zoom\Models\ZoomParticipant::where('contact_id', $invitation->contact_id)
                                ->where('zoom_meeting_id', $invitation->zoom_meeting_id)
                                ->first();
                            if ($participant) {
                                $participant->status = 'joined';
                                $participant->save();
                            }

                            // Fetch the Zoom Meeting and send the link!
                            $meeting = $invitation->zoomMeeting;
                            if ($meeting && $meeting->join_url) {
                                $contact = $invitation->contact;
                                $whatsAppService = app(\App\Modules\WhatsApp\Services\WhatsAppService::class);
                                
                                $text = "Awesome! Here is your Zoom Meeting Link for \"{$meeting->topic}\":\n\n{$meeting->join_url}\n\nSee you there!";
                                $whatsAppService->sendTextMessage($contact->phone_number, $text);
                                Log::info("Zoom link sent automatically to {$contact->phone_number} for meeting {$meeting->id}.");
                            }
                        }
                    }
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }
}

