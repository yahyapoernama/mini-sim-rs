<?php

namespace App\Http\Controllers;

use App\Http\Requests\Kunjungan\StoreKunjunganRequest;
use App\Http\Requests\Kunjungan\UpdateKunjunganRequest;
use App\Http\Services\KunjunganService;
use App\Http\Services\PasienService;
use App\Models\Kunjungan;
use App\Models\Master\Dokter;
use App\Models\Master\Penjamin;
use App\Models\Master\Poli;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class KunjunganController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected PasienService $pasien,
        protected KunjunganService $kunjungan,
    ) {}

    /**
     * menampilkan halaman CRUD Pasien
     */
    public function index(Request $request): View|JsonResponse
    {
        // If ajax, return JSON
        if ($request->ajax()) {
            $data = Kunjungan::get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('penjamin', function ($data) {
                    return $data->penjamin->nama_penjamin;
                })
                ->addColumn('action', function ($data) {
                    $html = null;
                    $html .= '<div class="d-flex">';
                    $html .= '<button class="btn btn-sm btn-warning edit-button me-2" data-id="' . $data->id . '"><i class="ti ti-edit"></i></button>';
                    $html .= '<button class="btn btn-sm btn-danger delete-button me-2" data-id="' . $data->id . '"><i class="ti ti-trash"></i></button>';
                    $html .= '</div>';
                    return $html;
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        // If not, return view
        return view('clients.kunjungan.index');
    }

    /**
     * select2 of dokter
     */
    public function select2Dokter(Request $request): JsonResponse
    {
        $query = strtolower($request->get('q'));

        try {
            $data = Dokter::select('id', 'kode_dokter', 'nama_dokter')
                ->where('kode_dokter', 'ilike', '%' . $query . '%')
                ->orWhere('nama_dokter', 'ilike', '%' . $query . '%')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->kode_dokter,
                        'name' => $item->nama_dokter,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data Dokter berhasil ditemukan',
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage(),
                'error' => $th,
            ]);
        }
    }

    /**
     * select2 of Poli
     */
    public function select2Poli(Request $request): JsonResponse
    {
        $query = strtolower($request->get('q'));

        try {
            $data = Poli::select('id', 'kode_poli', 'nama_poli')
                ->where('kode_poli', 'ilike', '%' . $query . '%')
                ->orWhere('nama_poli', 'ilike', '%' . $query . '%')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->kode_poli,
                        'name' => $item->nama_poli,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data Poli berhasil ditemukan',
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage(),
                'error' => $th,
            ]);
        }
    }

    /**
     * select2 of Penjamin
     */
    public function select2Penjamin(Request $request): JsonResponse
    {
        $query = strtolower($request->get('q'));

        try {
            $data = Penjamin::select('id', 'nama_penjamin')
                ->orWhere('nama_penjamin', 'ilike', '%' . $query . '%')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->nama_penjamin,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data Penjamin berhasil ditemukan',
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage(),
                'error' => $th,
            ]);
        }
    }

    /**
     * menyimpan data kunjungan
     */
    public function store(StoreKunjunganRequest $request): JsonResponse
    {
        try {
            $data = $this->kunjungan->createKunjungan($request->validated());
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data kunjungan berhasil ditambahkan',
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage(),
                'error' => $th,
            ]);
        }
    }

    /**
     * menampilkan data spesifik kunjungan
     */
    public function show(Kunjungan $kunjungan): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data kunjungan berhasil ditemukan',
            'data' => $kunjungan->load('pasien', 'dokter', 'poli', 'penjamin')
        ]);
    }

    /**
     * update data kunjungan
     */
    public function update(UpdateKunjunganRequest $request, Kunjungan $kunjungan): JsonResponse
    {
        try {
            $data = $this->kunjungan->updateKunjungan($request->validated(), $kunjungan);
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data kunjungan berhasil diupdate',
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage(),
                'error' => $th,
            ]);
        }
    }

    /**
     * delete data kunjungan
     */
    public function destroy(Kunjungan $kunjungan): JsonResponse
    {
        try {
            $this->kunjungan->deleteKunjungan($kunjungan);
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'Data kunjungan berhasil dihapus',
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage(),
                'error' => $th,
            ]);
        }
    }
}
