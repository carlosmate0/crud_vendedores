<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class Vendedor extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    protected static function booted()
    {
        static::created(function ($vendedor) {

            User::create([
                'name' => $vendedor->name,
                'email' => $vendedor->email,
                'password' => Hash::make('12345678'),
                'role' => 'vendedor',
            ]);

        });
    }
}