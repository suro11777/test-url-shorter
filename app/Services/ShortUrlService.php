<?php

namespace App\Services;

use App\Models\Link;
use Illuminate\Support\Str;

class ShortUrlService
{
    public function create(string $originalUrl, int $userId): Link
    {
        return Link::query()->create([
            'original_url' => $originalUrl,
            'short_code' => self::generateUniqueCode(),
            'user_id' => $userId,
        ]);
    }

    public static function generateUniqueCode(): string
    {
        do {
            $code = Str::random(6);
        } while (Link::query()->where('short_code', $code)->exists());

        return $code;
    }
}
