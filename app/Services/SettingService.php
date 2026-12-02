<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Reads (and caches) settings stored in the settings table.
 */
class SettingService
{
    /**
     * Get a setting value, or a default when missing.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        return Setting::query()->where('key', $key)->value('value') ?? $default;
    }

    /**
     * Get a setting as a JSON-decoded array (e.g. enabled payment methods).
     *
     * @return array<int, string>
     */
    public function getArray(string $key, array $default = []): array
    {
        $value = $this->get($key);
        if ($value === null) {
            return $default;
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : $default;
    }

    /**
     * Set (create or update) a setting value.
     */
    public function set(string $key, ?string $value): void
    {
        Setting::query()->updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'payments']);
    }
}
