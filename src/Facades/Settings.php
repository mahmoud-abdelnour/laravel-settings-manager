<?php
namespace MahmoudAbdelnour\LaravelSettingsManager\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static mixed get(string $key, mixed $default = null)
 * @method static \MahmoudAbdelnour\LaravelSettingsManager\SettingsManager set(string $key, mixed $value)
 * @method static bool has(string $key)
 * @method static \MahmoudAbdelnour\LaravelSettingsManager\SettingsManager forget(string $key)
 * @method static array all()
 * @method static \MahmoudAbdelnour\LaravelSettingsManager\SettingsManager clear()
 * @method static array group(string $group)
 * @method static \MahmoudAbdelnour\LaravelSettingsManager\SettingsManager setMultiple(array $settings)
 * @method static array getMultiple(array $keys, mixed $default = null)
 */
class Settings extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'settings';
    }
}