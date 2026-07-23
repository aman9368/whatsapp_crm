<?php

namespace App\Modules\Meetings\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Meetings\Services\OAuthService;
use App\Modules\Meetings\Models\MeetingAccount;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ZoomOAuthController extends Controller
{
    public function __construct(
        protected OAuthService $oauthService
    ) {}

    public function connect(Request $request): JsonResponse
    {
        $accountId = config('meetings.providers.zoom.account_id');
        if (!empty($accountId)) {
            try {
                $businessId = $request->user()?->business_id ?? 1;
                $userId = $request->user()?->id;

                $account = $this->oauthService->handleServerToServerConnect('zoom', $businessId, $userId);

                return response()->json([
                    'success'  => true,
                    'redirect' => route('meetings.index'),
                    'message'  => "Zoom account [{$account->email}] connected successfully!",
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Zoom Server-to-Server connection failed: ' . $e->getMessage(),
                ], 500);
            }
        }

        $url = $this->oauthService->getConnectUrl('zoom');

        return response()->json(['url' => $url]);
    }

    public function callback(Request $request)
    {
        $code = $request->input('code');
        if (!$code) {
            return redirect()->route('meetings.index')->with('error', 'Authorization code missing.');
        }

        $businessId = $request->user()->business_id ?? 1;
        $userId = $request->user()?->id;

        $account = $this->oauthService->handleCallback('zoom', $code, $businessId, $userId);

        return redirect()->route('meetings.index')
            ->with('status', "Zoom account [{$account->email}] connected successfully!");
    }

    public function disconnect(Request $request, MeetingAccount $account)
    {
        $this->oauthService->disconnect($account);

        return back()->with('status', "Zoom account [{$account->email}] disconnected.");
    }
}
