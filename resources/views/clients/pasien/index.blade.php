@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Data Pasien</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <x-buttons.add-data variant="primary" text="Tambah Data Pasien" />
                        <x-buttons.reload-table />
                    </div>
                    <table class="table table-bordered main-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No RM</th>
                                <th>Nama Pasien</th>
                                <th>Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Alamat</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @include('clients.pasien.modals')
@endpush

@push('scripts')
    <script>
        $(function() {
            const table = $('.main-table').DataTable({
                processing: true,
                serverSide: true,
                scrolX: true,
                ajax: '{{ route('pasien.index') }}',
                columns: [
                    { 
                        data: 'DT_RowIndex', 
                        name: 'DT_RowIndex', 
                        orderable: false, 
                        searchable: false,
                    },
                    {
                        data: 'no_rm',
                        name: 'no_rm'
                    },
                    {
                        data: 'nama_pasien',
                        name: 'nama_pasien'
                    },
                    {
                        data: 'tanggal_lahir',
                        name: 'tanggal_lahir'
                    },
                    {
                        data: 'jenis_kelamin',
                        name: 'jenis_kelamin'
                    },
                    {
                        data: 'alamat',
                        name: 'alamat'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
        });
    </script>
@endpush
