<?php

namespace MahmoudAbdelnour\LaravelSettingsManager;

use MahmoudAbdelnour\LaravelSettingsManager\Contracts\SettingsRepositoryInterface;

class SettingsManager
{
    public function __construct(
        private SettingsRepositoryInterface $repository
    ) {}

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->repository->get($key, $default);
    }

    public function set(string $key, mixed $value): self
    {
        $this->repository->set($key, $value);
        return $this;
    }

    public function has(string $key): bool
    {
        return $this->repository->has($key);
    }

    public function forget(string $key): self
    {
        $this->repository->forget($key);
        return $this;
    }

    public function all(): array
    {
        return $this->repository->all();
    }

    public function clear(): self
    {
        $this->repository->clear();
        return $this;
    }

    public function group(string $group): array
    {
        $all = $this->all();
        $grouped = [];

        foreach ($all as $key => $value) {
            if (str_starts_with($key, $group . '.')) {
                $grouped[substr($key, strlen($group) + 1)] = $value;
            }
        }

        return $grouped;
    }

    public function setMultiple(array $settings): self
    {
        foreach ($settings as $key => $value) {
            $this->set($key, $value);
        }

        return $this;
    }

    public function getMultiple(array $keys, mixed $default = null): array
    {
        $result = [];

        foreach ($keys as $key) {
            $result[$key] = $this->get($key, $default);
        }

        return $result;
    }
}