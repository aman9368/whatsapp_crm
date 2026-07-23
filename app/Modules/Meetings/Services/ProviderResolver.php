<?php

namespace App\Modules\Meetings\Services;

use App\Modules\Meetings\Contracts\MeetingProviderInterface;
use App\Modules\Meetings\Exceptions\ProviderException;
use App\Modules\Meetings\Providers\Zoom\ZoomProvider;

class ProviderResolver
{
    protected array $providers = [];

    public function __construct()
    {
        // Register default providers
        $this->registerProvider('zoom', new ZoomProvider());
    }

    public function registerProvider(string $name, MeetingProviderInterface $provider): void
    {
        $this->providers[strtolower($name)] = $provider;
    }

    public function resolve(string $providerName): MeetingProviderInterface
    {
        $key = strtolower($providerName);

        if (!isset($this->providers[$key])) {
            $configClass = config("meetings.providers.{$key}.class");
            if ($configClass && class_exists($configClass)) {
                $this->providers[$key] = app($configClass);
            } else {
                throw ProviderException::unsupported($providerName);
            }
        }

        return $this->providers[$key];
    }
}
