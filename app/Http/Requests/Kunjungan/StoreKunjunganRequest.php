<?php

namespace App\Http\Requests\Kunjungan;

use App\Enums\Instalasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKunjunganRequest extends FormRequest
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
            'no_registrasikunjungan'        => 'required|unique:kunjungans|max:255',
            'no_rm'                         => 'required|max:255',
            'tanggal_kunjungan'             => 'required|date',
            'kode_dokter'                   => 'required|max:255',
            'poli'                          => 'required|max:255',
            'instalasi'                     => ['required', Rule::enum(Instalasi::class)],
            'penjamin_id'                   => 'required|exists:master_penjamins,id',
            'transaksi'                     => 'array',
            'transaksi.nama_tindakan.*'     => 'max:255',
            'transaksi.harga.*'             => 'max:255',
            'transaksi.qty.*'               => 'max:255',
            'transaksi.subtotal.*'          => 'max:255',
            'total_harga'                   => 'required'
        ];
    }
}
