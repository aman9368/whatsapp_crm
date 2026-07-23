<?php

namespace App\Modules\WhatsApp\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $token;
    protected $phoneNumberId;
    protected $apiVersion;
    protected $baseUrl;

    public function __construct()
    {
        $this->token = config('services.meta.whatsapp_token');
        $this->phoneNumberId = config('services.meta.phone_number_id');
        $this->apiVersion = config('services.meta.api_version', 'v19.0');
        $this->baseUrl = "https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}";
    }

    /**
     * Send a template message
     */
    public function sendTemplateMessage($to, $templateName, $languageCode = 'en_US', $components = [])
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => [
                    'code' => $languageCode
                ]
            ]
        ];

        if (!empty($components)) {
            $payload['template']['components'] = $components;
        }

        return $this->post('/messages', $payload);
    }

    /**
     * Send a standard text message
     */
    public function sendTextMessage($to, $text)
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => [
                'body' => $text
            ]
        ];

        return $this->post('/messages', $payload);
    }

    /**
     * Fetch approved templates from Meta
     */
    public function getTemplates()
    {
        $wabaId = config('services.meta.waba_id'); // WhatsApp Business Account ID
        if (!$wabaId) {
            Log::error('META_WABA_ID is not set in .env');
            return null;
        }

        $url = "https://graph.facebook.com/{$this->apiVersion}/{$wabaId}/message_templates";
        
        $response = Http::withToken($this->token)->get($url);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Failed to fetch WhatsApp templates: ' . $response->body());
        return null;
    }

    /**
     * Create a new template on Meta
     */
    public function createTemplate($name, $language, $category, $components)
    {
        $wabaId = config('services.meta.waba_id');
        if (!$wabaId) {
            Log::error('META_WABA_ID is not set in .env');
            return null;
        }

        $url = "https://graph.facebook.com/{$this->apiVersion}/{$wabaId}/message_templates";
        
        $payload = [
            'name' => strtolower($name),
            'language' => $language,
            'category' => $category,
            'components' => $components
        ];

        $response = Http::withToken($this->token)->post($url, $payload);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Failed to create WhatsApp template: ' . $response->body());
        return [
            'error' => true,
            'message' => $response->json('error.message', 'Unknown error occurred.')
        ];
    }

    protected function post($endpoint, $payload)
    {
        $url = $this->baseUrl . $endpoint;
        
        $response = Http::withToken($this->token)
            ->post($url, $payload);

        if (!$response->successful()) {
            Log::error("WhatsApp API Error to endpoint {$endpoint}: " . $response->body());
        }

        return $response->json();
    }
}
