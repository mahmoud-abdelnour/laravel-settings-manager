<?php

namespace MahmoudAbdelnour\LaravelSettingsManager\Repositories;

use Illuminate\Support\Facades\Cache;
use MahmoudAbdelnour\LaravelSettingsManager\Contracts\SettingsRepositoryInterface;
use MahmoudAbdelnour\LaravelSettingsManager\Models\Setting;

class DatabaseSettingsRepository implements SettingsRepositoryInterface
{
    private array $cache = [];
    private bool $cacheEnabled;
    private int $cacheTtl;

    public function __construct()
    {
        $this->cacheEnabled = config('settings.cache.enabled', true);
        $this->cacheTtl = config('settings.cache.ttl', 3600);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $cacheKey = $this->getCacheKey($key);

        if ($this->cacheEnabled && Cache::has($cacheKey)) {
            $value = Cache::get($cacheKey);
            $this->cache[$key] = $value;
            return $value;
        }

        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        $value = $setting->value;
        $this->cache[$key] = $value;

        if ($this->cacheEnabled) {
            Cache::put($cacheKey, $value, $this->cacheTtl);
        }

        return $value;
    }

    public function set(string $key, mixed $value): void
    {
        $setting = Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $this->extractGroup($key),
            ]
        );

        $this->cache[$key] = $setting->value;

        if ($this->cacheEnabled) {
            Cache::put($this->getCacheKey($key), $setting->value, $this->cacheTtl);
        }
    }

    public function has(string $key): bool
    {
        if (isset($this->cache[$key])) {
            return true;
        }

        $cacheKey = $this->getCacheKey($key);

        if ($this->cacheEnabled && Cache::has($cacheKey)) {
            return true;
        }

        return Setting::where('key', $key)->exists();
    }

    public function forget(string $key): void
    {
        Setting::where('key', $key)->delete();

        unset($this->cache[$key]);

        if ($this->cacheEnabled) {
            Cache::forget($this->getCacheKey($key));
        }
    }

    public function all(): array
    {
        return Setting::all()->pluck('value', 'key')->toArray();
    }

    public function clear(): void
    {
        Setting::truncate();
        $this->cache = [];

        if ($this->cacheEnabled) {
            Cache::tags(['settings'])->flush();
        }
    }

    private function getCacheKey(string $key): string
    {
        return 'settings.' . $key;
    }

    private function extractGroup(string $key): ?string
    {
        if (str_contains($key, '.')) {
            return explode('.', $key)[0];
        }

        return null;
    }
}