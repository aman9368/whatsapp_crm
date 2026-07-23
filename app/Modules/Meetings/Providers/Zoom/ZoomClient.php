<?php

namespace App\Modules\Meetings\Providers\Zoom;

use App\Modules\Meetings\Exceptions\ZoomApiException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ZoomClient
{
    protected string $baseUrl;
    protected string $clientId;
    protected string $clientSecret;

    public function __construct()
    {
        $this->baseUrl = config('meetings.providers.zoom.api_base_url', 'https://api.zoom.us/v2');
        $this->clientId = config('meetings.providers.zoom.client_id', '');
        $this->clientSecret = config('meetings.providers.zoom.client_secret', '');
    }

    /**
     * Get OAuth token using Server-to-Server Account Credentials flow.
     */
    public function getAccountCredentialsToken(?string $accountId = null): array
    {
        $accountId = $accountId ?: config('meetings.providers.zoom.account_id', '');
        $tokenUrl = config('meetings.providers.zoom.token_url', 'https://zoom.us/oauth/token');

        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->clientSecret)
            ->post($tokenUrl, [
                'grant_type' => 'account_credentials',
                'account_id' => $accountId,
            ]);

        if ($response->failed()) {
            throw new ZoomApiException(
                "Zoom Server-to-Server OAuth failed: " . $response->body(),
                $response->status(),
                $response->json() ?? []
            );
        }

        return $response->json();
    }

    /**
     * Exchange authorization code for OAuth tokens.
     */
    public function exchangeCode(string $code, string $redirectUri): array
    {
        $tokenUrl = config('meetings.providers.zoom.token_url', 'https://zoom.us/oauth/token');

        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->clientSecret)
            ->post($tokenUrl, [
                'grant_type'   => 'authorization_code',
                'code'         => $code,
                'redirect_uri' => $redirectUri,
            ]);

        if ($response->failed()) {
            throw new ZoomApiException(
                "Zoom OAuth token exchange failed: " . $response->body(),
                $response->status(),
                $response->json() ?? []
            );
        }

        return $response->json();
    }

    /**
     * Refresh an expired OAuth access token.
     */
    public function refreshToken(string $refreshToken): array
    {
        $tokenUrl = config('meetings.providers.zoom.token_url', 'https://zoom.us/oauth/token');

        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->clientSecret)
            ->post($tokenUrl, [
                'grant_type'    => 'refresh_token',
                'refresh_token' => $refreshToken,
            ]);

        if ($response->failed()) {
            throw new ZoomApiException(
                "Zoom OAuth token refresh failed: " . $response->body(),
                $response->status(),
                $response->json() ?? []
            );
        }

        return $response->json();
    }

    /**
     * Fetch user profile from Zoom API.
     */
    public function getUserProfile(string $accessToken): array
    {
        return $this->get('/users/me', $accessToken);
    }

    /**
     * GET request to Zoom API.
     */
    public function get(string $endpoint, string $accessToken, array $query = []): array
    {
        return $this->request('GET', $endpoint, $accessToken, $query);
    }

    /**
     * POST request to Zoom API.
     */
    public function post(string $endpoint, string $accessToken, array $body = []): array
    {
        return $this->request('POST', $endpoint, $accessToken, $body);
    }

    /**
     * PATCH request to Zoom API.
     */
    public function patch(string $endpoint, string $accessToken, array $body = []): array
    {
        return $this->request('PATCH', $endpoint, $accessToken, $body);
    }

    /**
     * DELETE request to Zoom API.
     */
    public function delete(string $endpoint, string $accessToken, array $query = []): array
    {
        return $this->request('DELETE', $endpoint, $accessToken, $query);
    }

    /**
     * Send HTTP request to Zoom REST API with telemetry and error handling.
     */
    protected function request(string $method, string $endpoint, string $accessToken, array $payload = []): array
    {
        $url = ltrim($endpoint, '/');
        $fullUrl = "{$this->baseUrl}/{$url}";
        $startTime = microtime(true);

        $httpRequest = Http::withToken($accessToken)
            ->acceptJson();

        if (in_array(strtoupper($method), ['POST', 'PATCH', 'PUT'])) {
            $response = $httpRequest->$method($fullUrl, $payload);
        } else {
            $response = $httpRequest->$method($fullUrl, $payload);
        }

        $durationMs = (int) round((microtime(true) - $startTime) * 1000);

        if ($response->failed()) {
            Log::error("Zoom API Exception [{$method} {$url}]: " . $response->body(), [
                'status_code' => $response->status(),
                'duration_ms' => $durationMs,
            ]);

            throw new ZoomApiException(
                "Zoom API Request Failed [{$response->status()}]: " . ($response->json()['message'] ?? $response->body()),
                $response->status(),
                $response->json() ?? []
            );
        }

        return $response->json() ?? [];
    }
}
