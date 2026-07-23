<?php

namespace App\Modules\Meetings\Services;

use App\Modules\Meetings\Contracts\MeetingAccountRepositoryInterface;
use App\Modules\Meetings\Models\MeetingAccount;
use App\Modules\Meetings\Exceptions\TokenExpiredException;

class OAuthService
{
    public function __construct(
        protected ProviderResolver $resolver,
        protected MeetingAccountRepositoryInterface $accountRepo
    ) {}

    public function getConnectUrl(string $provider = 'zoom'): string
    {
        $clientId = config("meetings.providers.{$provider}.client_id");
        $redirectUri = urlencode(config("meetings.providers.{$provider}.redirect_uri"));
        $authUrl = config("meetings.providers.{$provider}.authorize_url");

        return "{$authUrl}?response_type=code&client_id={$clientId}&redirect_uri={$redirectUri}";
    }

    public function handleCallback(string $provider, string $code, int|string $businessId, ?int $userId = null): MeetingAccount
    {
        $providerInstance = $this->resolver->resolve($provider);
        $redirectUri = config("meetings.providers.{$provider}.redirect_uri");

        $tokenDto = $providerInstance->connect($code, $redirectUri);

        return $this->accountRepo->createOrUpdate(
            [
                'business_id'          => $businessId,
                'provider'             => strtolower($provider),
                'provider_account_id'  => $tokenDto->providerAccountId,
            ],
            [
                'email'            => $tokenDto->email,
                'display_name'     => $tokenDto->displayName,
                'access_token'     => $tokenDto->accessToken,
                'refresh_token'    => $tokenDto->refreshToken,
                'token_expires_at' => $tokenDto->getCalculatedExpiresAt(),
                'status'           => 'active',
                'created_by'       => $userId,
            ]
        );
    }

    public function handleServerToServerConnect(string $provider, int|string $businessId, ?int $userId = null): MeetingAccount
    {
        $providerInstance = $this->resolver->resolve($provider);
        if (method_exists($providerInstance, 'connectServerToServer')) {
            $tokenDto = $providerInstance->connectServerToServer();
        } else {
            throw new \RuntimeException("Provider {$provider} does not support Server-to-Server connection.");
        }

        return $this->accountRepo->createOrUpdate(
            [
                'business_id'          => $businessId,
                'provider'             => strtolower($provider),
                'provider_account_id'  => $tokenDto->providerAccountId,
            ],
            [
                'email'            => $tokenDto->email,
                'display_name'     => $tokenDto->displayName,
                'access_token'     => $tokenDto->accessToken,
                'refresh_token'    => $tokenDto->refreshToken,
                'token_expires_at' => $tokenDto->getCalculatedExpiresAt(),
                'status'           => 'active',
                'created_by'       => $userId,
            ]
        );
    }

    public function refreshTokenIfNeeded(MeetingAccount $account): MeetingAccount
    {
        if (!$account->isExpired()) {
            return $account;
        }

        $providerInstance = $this->resolver->resolve($account->provider);
        $tokenDto = $providerInstance->refreshToken($account);

        $this->accountRepo->updateTokens(
            $account,
            $tokenDto->accessToken,
            $tokenDto->refreshToken,
            $tokenDto->expiresInSeconds
        );

        return $account->fresh();
    }

    public function disconnect(MeetingAccount $account): bool
    {
        $providerInstance = $this->resolver->resolve($account->provider);
        $providerInstance->disconnect($account);

        return $this->accountRepo->updateStatus($account, 'disconnected');
    }
}
