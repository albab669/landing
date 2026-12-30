<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajar extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'jawatan',
        'kelayakan',
        'pengalaman',
        'kepakaran',
        'inisial',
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
