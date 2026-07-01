<?php

namespace App\Http\Controllers;

use App\Models\ClickLog;
use App\Models\Link;
use Symfony\Component\HttpFoundation\Response;

class RedirectController extends Controller
{
    public function __invoke(string $shortCode): Response
    {
        $link = Link::query()->where('short_code', $shortCode)->firstOrFail();

        ClickLog::query()->create([
            'link_id' => $link->getKey(),
            'ip_address' => request()->ip(),
        ]);

        return redirect()->away($link->original_url);
    }
}
