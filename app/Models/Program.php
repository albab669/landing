<?php

namespace App\Models;

use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'nama',
        'kategori',
        'tahap',
        'mod',
        'yuran',
        'kekerapan',
        'tempoh',
        'ikon',
        'ringkasan',
        'sorotan',
        'popular',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mod' => 'array',
            'sorotan' => 'array',
            'yuran' => 'integer',
            'popular' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Jadual, $this>
     */
    public function jaduals(): HasMany
    {
        return $this->hasMany(Jadual::class);
    }

    /**
     * @return HasMany<Pendaftaran, $this>
     */
    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }
}
