<?php

namespace MahmoudAbdelnour\LaravelSettingsManager\Contracts;

interface SettingsRepositoryInterface
{
    public function get(string $key, mixed $default = null): mixed;
    
    public function set(string $key, mixed $value): void;
    
    public function has(string $key): bool;
    
    public function forget(string $key): void;
    
    public function all(): array;
    
    public function clear(): void;
}
