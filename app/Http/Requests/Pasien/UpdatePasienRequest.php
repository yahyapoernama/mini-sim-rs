<?php

namespace App\Http\Requests\Pasien;

use App\Enums\JenisKelamin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePasienRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'no_rm'         => [
                'required',
                'max:255',
                Rule::unique('pasiens')->ignore($this->pasien->id)
            ],
            'nama_pasien'   => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => ['required', Rule::enum(JenisKelamin::class)],
            'alamat'        => 'required|max:255',
        ];
    }
}
