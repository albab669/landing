<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'peranan',
        'ulasan',
        'program',
        'bintang',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bintang' => 'integer',
            'aktif' => 'boolean',
        ];
    }
}
