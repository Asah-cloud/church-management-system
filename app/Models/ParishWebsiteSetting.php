<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParishWebsiteSetting extends Model
{
    protected $fillable = [
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'whatsapp_url',
        'additional_social_links',
        'hero_eyebrow',
        'hero_title',
        'hero_description',
        'history_heading',
        'history_content',
        'outstations_intro',
        'outstation_one_name',
        'outstation_one_location',
        'outstation_two_name',
        'outstation_two_location',
        'mission_title',
        'mission_description',
        'parish_life_heading',
        'parish_life_description',
        'parish_life_groups',
        'gallery_heading',
        'gallery_description',
    ];

    protected function casts(): array
    {
        return [
            'additional_social_links' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /** @return array<string, array{label: string, url: string}> */
    public function socialLinks(): array
    {
        $links = [
            'facebook' => ['label' => 'Facebook', 'url' => $this->facebook_url],
            'instagram' => ['label' => 'Instagram', 'url' => $this->instagram_url],
            'youtube' => ['label' => 'YouTube', 'url' => $this->youtube_url],
            'whatsapp' => ['label' => 'WhatsApp', 'url' => $this->whatsapp_url],
        ];

        foreach ($this->additional_social_links ?? [] as $index => $link) {
            $platform = $link['platform'] ?? 'other';
            $url = $link['url'] ?? null;

            if (! filled($url)) {
                continue;
            }

            $label = filled($link['label'] ?? null)
                ? $link['label']
                : match ($platform) {
                    'tiktok' => 'TikTok',
                    'linkedin' => 'LinkedIn',
                    'x' => 'X (Twitter)',
                    'telegram' => 'Telegram',
                    default => 'Website',
                };

            $links["{$platform}-{$index}"] = [
                'label' => $label,
                'url' => $url,
            ];
        }

        return array_filter($links, fn (array $link): bool => filled($link['url']));
    }
}
