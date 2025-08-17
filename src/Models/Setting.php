<?php

namespace MahmoudAbdelnour\LaravelSettingsManager\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'description',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getTable()
    {
        return config('settings.table_name', 'settings');
    }

    protected function value(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->castValue($value, $this->type),
            set: fn ($value) => [
                'value' => $this->serializeValue($value),
                'type' => $this->determineType($value),
            ]
        );
    }

    private function castValue($value, $type)
    {
        return match ($type) {
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            'float' => (float) $value,
            'array', 'object' => json_decode($value, true),
            'null' => null,
            default => $value,
        };
    }

    private function serializeValue($value): string
    {
        if (is_array($value) || is_object($value)) {
            return json_encode($value);
        }

        return (string) $value;
    }

    private function determineType($value): string
    {
        return match (true) {
            is_null($value) => 'null',
            is_bool($value) => 'boolean',
            is_int($value) => 'integer',
            is_float($value) => 'float',
            is_array($value) => 'array',
            is_object($value) => 'object',
            default => 'string',
        };
    }
}
