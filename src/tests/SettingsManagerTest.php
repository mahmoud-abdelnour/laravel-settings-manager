<?php

namespace MahmoudAbdelnour\LaravelSettingsManager\Tests;

use Orchestra\Testbench\TestCase;
use MahmoudAbdelnour\LaravelSettingsManager\Facades\Settings;
use MahmoudAbdelnour\LaravelSettingsManager\SettingsServiceProvider;

class SettingsManagerTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [SettingsServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Settings' => Settings::class,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate')->run();
    }

    public function test_can_set_and_get_setting(): void
    {
        Settings::set('test_key', 'test_value');
        
        $this->assertEquals('test_value', Settings::get('test_key'));
    }

    public function test_can_check_if_setting_exists(): void
    {
        Settings::set('existing_key', 'value');
        
        $this->assertTrue(Settings::has('existing_key'));
        $this->assertFalse(Settings::has('non_existing_key'));
    }

    public function test_can_forget_setting(): void
    {
        Settings::set('key_to_forget', 'value');
        Settings::forget('key_to_forget');
        
        $this->assertFalse(Settings::has('key_to_forget'));
    }

    public function test_can_handle_different_data_types(): void
    {
        Settings::set('string_value', 'hello');
        Settings::set('integer_value', 42);
        Settings::set('boolean_value', true);
        Settings::set('array_value', ['a', 'b', 'c']);
        
        $this->assertEquals('hello', Settings::get('string_value'));
        $this->assertEquals(42, Settings::get('integer_value'));
        $this->assertTrue(Settings::get('boolean_value'));
        $this->assertEquals(['a', 'b', 'c'], Settings::get('array_value'));
    }

    public function test_can_get_grouped_settings(): void
    {
        Settings::set('app.name', 'My App');
        Settings::set('app.version', '1.0.0');
        Settings::set('db.host', 'localhost');
        
        $appSettings = Settings::group('app');
        
        $this->assertEquals(['name' => 'My App', 'version' => '1.0.0'], $appSettings);
    }
}
