<?php

namespace App\Http\Controllers\api;

use App\Enums\JenisKelamin;
use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Pasien::all(),
            'message' => 'Pasiens fetched successfully',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_rm' => 'required|unique:pasiens',
            'nama_pasien'   => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => ['required', Rule::enum(JenisKelamin::class)],
            'alamat'        => 'required|max:255',
        ]);

        $data = Pasien::create($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Pasien created successfully',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json([
            'success' => true,
            'data' => Pasien::find($id)->load('kunjungan'),
            'message' => 'Pasien and Kunjungan fetched successfully',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'no_rm'         => [
                'required',
                'max:255',
                Rule::unique('pasiens')->ignore($request->pasien->id)
            ],
            'nama_pasien'   => 'required|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => ['required', Rule::enum(JenisKelamin::class)],
            'alamat'        => 'required|max:255',
        ]);

        $data = Pasien::find($id)->update($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Pasiens updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json([
            'success' => true,
            'data' => Pasien::find($id)->delete(),
            'message' => 'Pasien deleted successfully',
        ]);
    }
}
