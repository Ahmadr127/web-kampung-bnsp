<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['judul', 'tanggal', 'deskripsi', 'is_aktif'])]
class Event extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    public function lombas(): HasMany
    {
        return $this->hasMany(Lomba::class);
    }

    public static function aktif(): ?self
    {
        return static::query()->where('is_aktif', true)->latest('tanggal')->first();
    }
}
