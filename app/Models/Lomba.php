<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['event_id', 'nama', 'slug', 'deskripsi', 'gambar', 'kuota', 'is_open'])]
class Lomba extends Model
{
    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'kuota' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Lomba $lomba): void {
            if (empty($lomba->slug)) {
                $lomba->slug = Str::slug($lomba->nama);
            }
        });
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function juaras(): HasMany
    {
        return $this->hasMany(Juara::class);
    }

    public function sisaKuota(): int
    {
        $terpakai = $this->pendaftarans()
            ->whereIn('status', ['pending', 'diterima'])
            ->count();

        return max(0, $this->kuota - $terpakai);
    }

    public function canRegister(): bool
    {
        return $this->is_open && $this->sisaKuota() > 0;
    }
}
