@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Data Kunjungan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex mb-3">
                        <x-buttons.add-data variant="primary" text="Tambah Data Kunjungan" />
                        <x-buttons.reload-table />
                    </div>
                    <table class="table table-bordered main-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Kunjungan</th>
                                <th>Poli</th>
                                <th>Instalasi</th>
                                <th>Dokter</th>
                                <th>Penjamin</th>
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
    @include('clients.kunjungan.create-modals')
    @include('clients.kunjungan.edit-modals')
@endpush

@push('scripts')
    <script>
        $(function() {
            const table = $('.main-table').DataTable({
                processing: true,
                serverSide: true,
                scrolX: true,
                ajax: '{{ route('kunjungan.index') }}',
                columns: [
                    { 
                        data: 'DT_RowIndex', 
                        name: 'DT_RowIndex', 
                        orderable: false, 
                        searchable: false,
                    },
                    {
                        data: 'tanggal_kunjungan',
                        name: 'tanggal_kunjungan'
                    },
                    {
                        data: 'poli',
                        name: 'poli'
                    },
                    {
                        data: 'instalasi',
                        name: 'instalasi'
                    },
                    {
                        data: 'kode_dokter',
                        name: 'kode_dokter'
                    },
                    {
                        data: 'penjamin',
                        name: 'penjamin'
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