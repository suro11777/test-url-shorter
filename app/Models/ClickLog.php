<?php

namespace App\Models;

use Database\Factories\ClickLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClickLog extends Model
{
    /** @use HasFactory<ClickLogFactory> */
    use HasFactory;

    protected $fillable = [
        'link_id',
        'ip_address',
    ];

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }
}
