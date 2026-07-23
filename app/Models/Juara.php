<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'lomba_id',
    'pendaftaran_id',
    'nama_juara',
    'peringkat',
    'keterangan',
])]
class Juara extends Model
{
    protected function casts(): array
    {
        return [
            'peringkat' => 'integer',
        ];
    }

    public function lomba(): BelongsTo
    {
        return $this->belongsTo(Lomba::class);
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function labelPeringkat(): string
    {
        return match ($this->peringkat) {
            1 => 'Juara 1',
            2 => 'Juara 2',
            3 => 'Juara 3',
            default => 'Peringkat '.$this->peringkat,
        };
    }
}
