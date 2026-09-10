<?php

namespace App\Models;

use Database\Factories\SchoolFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class School extends Model
{
    /** @use HasFactory<SchoolFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'street',
        'street1',
        'zip_id',
        'phone',
        'fax',
        'active',
        'is_sandbox',
    ];

    public function casts(): array
    {
        return [
            'active' => 'boolean',
            'is_sandbox' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('sandbox_school_id'));
        static::deleted(fn () => Cache::forget('sandbox_school_id'));
    }

    public static function sandboxId(): ?int
    {
        return Cache::rememberForever(
            'sandbox_school_id',
            fn () => static::where('is_sandbox', true)->value('id')
        );
    }
}
