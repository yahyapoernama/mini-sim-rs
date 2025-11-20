<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pasien\StorePasienRequest;
use App\Http\Requests\Pasien\UpdatePasienRequest;
use App\Http\Services\PasienService;
use App\Models\Pasien;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PasienController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected PasienService $pasien,
    ) {}

    /**
     * menampilkan halaman CRUD Pasien
     */
    public function index(Request $request): View|JsonResponse
    {
        // If ajax, return JSON
        if ($request->ajax()) {
            $data = Pasien::get();

            return DataTables::of($data)
                ->addIndexColumn()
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
        return view('clients.pasien.index');
    }

    /**
     * menyimpan data pasien
     */
    public function store(StorePasienRequest $request): JsonResponse
    {
        try {
            $data = $this->pasien->createPasien($request->validated());
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data pasien berhasil ditambahkan',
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
     * menampilkan data spesifik pasien
     */
    public function show(Pasien $pasien): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Data pasien berhasil ditemukan',
            'data' => $pasien
        ]);
    }

    /**
     * update data pasien
     */
    public function update(UpdatePasienRequest $request, Pasien $pasien): JsonResponse
    {
        try {
            $data = $this->pasien->updatePasien($request->validated(), $pasien);
            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data pasien berhasil diupdate',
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
     * delete data pasien
     */
    public function destroy(Pasien $pasien): JsonResponse
    {
        try {
            $this->pasien->deletePasien($pasien);
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'Data pasien berhasil dihapus',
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
     * select2 of pasien
     */
    public function select2(Request $request): JsonResponse
    {
        $query = strtolower($request->get('q'));

        try {
            $data = Pasien::select('id', 'no_rm', 'nama_pasien')
                ->where('nama_pasien', 'ilike', '%' . $query . '%')
                ->orWhere('no_rm', 'ilike', '%' . $query . '%')
                ->limit(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->no_rm,
                        'name' => $item->nama_pasien,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Data Pasien berhasil ditemukan',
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
