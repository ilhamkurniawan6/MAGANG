<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUmkmRequest extends FormRequest
{
    /**
     * Normalisasi nomor WhatsApp sebelum validasi.
     */
    protected function prepareForValidation(): void
    {
        $normalize = function ($number) {
            if (!is_string($number)) {
                return $number;
            }

            $number = preg_replace('/\D+/', '', $number);

            if (str_starts_with($number, '0')) {
                $number = '62' . substr($number, 1);
            } elseif (str_starts_with($number, '8')) {
                $number = '62' . $number;
            }

            return $number;
        };

        $this->merge([
            'no_wa' => $normalize($this->input('no_wa')),
            'kontak_wa' => $normalize($this->input('kontak_wa')),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // User Data
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:8',
            'no_wa' => [
		'required',
		'string',
		'regex:/^628[0-9]{8,11}$/',
		'unique:users,no_wa',
		],

            // UMKM Data
            'kategori_id' => 'required|exists:kategori_umkm,id',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak_wa' => [
                'required',
                'string',
                'regex:/^628[0-9]{8,11}$/',
            ],
            'email_usaha' => 'nullable|email|max:255',
            'deskripsi' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.regex' => 'Nomor WhatsApp harus menggunakan nomor Indonesia yang valid.',
            'kontak_wa.required' => 'Nomor WhatsApp usaha wajib diisi.',
            'kontak_wa.regex' => 'Nomor WhatsApp usaha harus menggunakan nomor Indonesia yang valid.',
        ];
    }
}