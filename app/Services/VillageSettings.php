<?php

namespace App\Services;

use App\Models\VillageSetting;
use Illuminate\Support\Facades\Cache;

class VillageSettings
{
    private const CACHE_KEY = 'village_settings';

    private const CACHE_TTL = 3600;

    /** @var array<string, string|null>|null */
    private ?array $settings = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        return $settings[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        VillageSetting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value],
        );

        $this->flush();
    }

    /**
     * @return array<string, string|null>
     */
    public function all(): array
    {
        if ($this->settings !== null) {
            return $this->settings;
        }

        $this->settings = Cache::remember(
            self::CACHE_KEY,
            self::CACHE_TTL,
            fn (): array => VillageSetting::query()
                ->pluck('value', 'key')
                ->all(),
        );

        return $this->settings;
    }

    public function flush(): void
    {
        $this->settings = null;
        Cache::forget(self::CACHE_KEY);
    }

    public function villageName(): string
    {
        return (string) $this->get('village_name', 'Desa');
    }

    public function logo(): ?string
    {
        return $this->get('logo');
    }

    public function villagePhoto(): ?string
    {
        return $this->get('village_photo');
    }

    public function favicon(): ?string
    {
        return $this->get('favicon');
    }

    public function tagline(): ?string
    {
        return $this->get('tagline');
    }

    public function address(): ?string
    {
        return $this->get('address');
    }

    public function phone(): ?string
    {
        return $this->get('phone');
    }

    public function email(): ?string
    {
        return $this->get('email');
    }

    /**
     * @return array<string, string|null>
     */
    public function socialMedia(): array
    {
        $raw = $this->get('social_media');

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }

    public function officeHours(): ?string
    {
        return $this->get('office_hours');
    }

    public function mapEmbed(): ?string
    {
        return $this->get('map_embed');
    }
}
