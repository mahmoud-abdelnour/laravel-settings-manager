<?php

namespace MahmoudAbdelnour\LaravelSettingsManager\Commands;

use Illuminate\Console\Command;
use MahmoudAbdelnour\LaravelSettingsManager\Facades\Settings;

class ClearSettingsCommand extends Command
{
    protected $signature = 'settings:clear';

    protected $description = 'Clear all settings from the database and cache';

    public function handle(): int
    {
        Settings::clear();

        $this->info('All settings have been cleared successfully.');

        return self::SUCCESS;
    }
}