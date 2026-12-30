<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'soalan',
        'jawapan',
        'susunan',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'susunan' => 'integer',
            'aktif' => 'boolean',
        ];
    }
}
