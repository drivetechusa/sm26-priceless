<?php

namespace App\Models;

use Database\Factories\ApiClientFactory;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class ApiClient extends Model implements AuthenticatableContract
{
    /** @use HasFactory<ApiClientFactory> */
    use Authenticatable, HasApiTokens, HasFactory;

    protected $fillable = [
        'name',
        'contact_email',
        'active',
        'sandbox',
    ];

    public function casts(): array
    {
        return [
            'active' => 'boolean',
            'sandbox' => 'boolean',
        ];
    }
}
