<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pengguna.kelola');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $id = $this->route('pengguna')?->id;
        $sandi = [$this->isMethod('post') ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'];

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:160', Rule::unique('users', 'email')->ignore($id)],
            'password' => $sandi,
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'roles.required' => 'Pilih minimal satu peran.',
            'roles.*.exists' => 'Peran tidak dikenal.',
        ];
    }
}
