<?php

namespace App\Http\Requests;

use App\Models\Pendaftaran;
use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_peserta' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'string', 'max:20'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $exists = Pendaftaran::query()
                ->where('user_id', $this->user()->id)
                ->where('lomba_id', $this->route('lomba')->id)
                ->exists();

            if ($exists) {
                $validator->errors()->add('nama_peserta', 'Anda sudah mendaftar pada lomba ini.');
            }
        });
    }
}
