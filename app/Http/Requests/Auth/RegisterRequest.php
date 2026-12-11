<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Isi dulu nama lengkap Anda.',
            'email.required' => 'Isi dulu alamat email Anda.',
            'email.email' => 'Format alamat email kurang tepat.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk saja.',
            'password.required' => 'Buat kata sandi minimal 8 karakter.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangi kata sandi belum sama.',
        ];
    }
}
