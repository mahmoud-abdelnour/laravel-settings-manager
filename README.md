# Laravel Settings Manager

A comprehensive settings management package for Laravel applications that provides a simple and elegant way to store, retrieve, and manage application settings.

## Features

- **Database Storage**: Stores settings in your database with automatic type casting
- **Caching Support**: Built-in caching for improved performance
- **Type Safety**: Automatic type detection and casting for various data types
- **Grouping**: Organize settings into logical groups
- **Artisan Commands**: Clear settings via command line


## Installation

Install the package via Composer:

update composer.json

```bash
   "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/mahmoud-abdelnour/laravel-settings-manager.git"
        }
   ],

   "require": {   
     "mahmoud-abdelnour/laravel-settings-manager": "@dev"
   },
```


```bash
composer update
```

Publish and run the migrations:

```bash
php artisan vendor:publish --tag=settings-migrations
php artisan migrate
```

Optionally, publish the configuration file:

```bash
php artisan vendor:publish --tag=settings-config
```



## Usage

### Basic Usage

```php
use MahmoudAbdelnour\LaravelSettingsManager\Facades\Settings;

// Set a setting
Settings::set('app.name', 'My Application');

// Get a setting
$appName = Settings::get('app.name');

// Get with default value
$theme = Settings::get('app.theme', 'light');

// Check if setting exists
if (Settings::has('app.name')) {
    // Setting exists
}

// Remove a setting
Settings::forget('app.name');
```

### Working with Different Data Types

The package automatically handles type casting:

```php
Settings::set('user.active', true);           // Boolean
Settings::set('user.age', 25);               // Integer
Settings::set('user.rate', 4.5);             // Float
Settings::set('user.preferences', [          // Array
    'theme' => 'dark',
    'notifications' => true
]);

$isActive = Settings::get('user.active');    // Returns boolean true
$age = Settings::get('user.age');            // Returns integer 25
$preferences = Settings::get('user.preferences'); // Returns array
```

### Grouped Settings

```php
// Set grouped settings
Settings::set('mail.driver', 'smtp');
Settings::set('mail.host', 'smtp.gmail.com');
Settings::set('mail.port', 587);

// Get all settings in a group
$mailSettings = Settings::group('mail');
// Returns: ['driver' => 'smtp', 'host' => 'smtp.gmail.com', 'port' => 587]
```

### Batch Operations

```php
// Set multiple settings at once
Settings::setMultiple([
    'app.name' => 'My App',
    'app.version' => '1.0.0',
    'app.debug' => false
]);

// Get multiple settings
$settings = Settings::getMultiple(['app.name', 'app.version', 'app.debug']);
```

### Artisan Commands

Clear all settings:

```bash
php artisan settings:clear
```

## Configuration

The configuration file allows you to customize:

- Database table name
- Cache settings (enable/disable, TTL)

```php
return [
    'table_name' => 'settings',
    'cache' => [
        'enabled' => true,
        'ttl' => 3600, // 1 hour
    ],
];
```



