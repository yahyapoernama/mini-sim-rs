<div class="modal fade" id="editModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" spellcheck="false">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Data Kunjungan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <span class="label">Nomor Registrasi Kunjungan</span>
                        <input type="text" class="form-control disabled" name="no_registrasikunjungan"
                            placeholder="Masukkan Nomor Registrasi Kunjungan Medis" readonly required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Pasien</span>
                        <select class="edit-no-rm-select2 form-control" name="no_rm"></select>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Tanggal Kunjungan</span>
                        <input type="date" name="tanggal_kunjungan" class="form-control"
                            placeholder="Masukkan Tanggal Kunjungan" required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Dokter</span>
                        <select class="edit-kode-dokter-select2 form-control" name="kode_dokter"></select>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Poli</span>
                        <select class="edit-poli-select2 form-control" name="poli"></select>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Instalasi</span>
                        <select name="instalasi" class="form-control edit-instalasi select2" required>
                            <option selected disabled>-- Pilih Instalasi --</option>
                            <option value="Rawat Jalan">Rawat Jalan</option>
                            <option value="IGD">IGD</option>
                            <option value="Rawat Inap">Rawat Inap</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Penjamin</span>
                        <select class="edit-penjamin-select2 form-control" name="penjamin_id"></select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@pushOnce('scripts')
    <script>
        $(function() {
            $(".edit-no-rm-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#editModal'),
                ajax: {
                    url: '{{ route('pasien.utils.select2') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function(data, params) {
                        return {
                            results: data.data.map(item => ({
                                id: item.id,
                                text: item.name
                            }))
                        };
                    },
                    cache: true
                },
                placeholder: 'Cari Pasien',
            });

            $(".edit-kode-dokter-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#editModal'),
                ajax: {
                    url: '{{ route('kunjungan.utils.select2.dokter') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function(data, params) {
                        return {
                            results: data.data.map(item => ({
                                id: item.id,
                                text: item.name
                            }))
                        };
                    },
                    cache: true
                },
                placeholder: 'Cari Dokter',
            });

            $(".edit-poli-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#editModal'),
                ajax: {
                    url: '{{ route('kunjungan.utils.select2.poli') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function(data, params) {
                        return {
                            results: data.data.map(item => ({
                                id: item.id,
                                text: item.name
                            }))
                        };
                    },
                    cache: true
                },
                placeholder: 'Cari Poli',
            });

            $(".edit-penjamin-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#editModal'),
                ajax: {
                    url: '{{ route('kunjungan.utils.select2.penjamin') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term, // search term
                        };
                    },
                    processResults: function(data, params) {
                        return {
                            results: data.data.map(item => ({
                                id: item.id,
                                text: item.name
                            }))
                        };
                    },
                    cache: true
                },
                placeholder: 'Cari Penjamin',
            });

            $(document).on('click', '.edit-button', function() {
                const id = $(this).data('id');
                $.ajax({
                    type: 'GET',
                    url: '{{ url('kunjungan') }}' + '/' + id,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response.success);
                        if (response.success) {
                            const $form = $('#editForm');
                            $form.data('id', id);
                            $form.find('input[name=no_registrasikunjungan]').val(response.data
                                .no_registrasikunjungan);
                            $form.find('input[name=tanggal_kunjungan]').val(response.data
                                .tanggal_kunjungan);
                            $form.find(".edit-no-rm-select2").select2("trigger", "select", {
                                data: {
                                    id: response.data.no_rm,
                                    text: response.data.pasien.nama_pasien
                                }
                            });
                            $form.find(".edit-kode-dokter-select2").select2("trigger", "select", {
                                data: {
                                    id: response.data.kode_dokter,
                                    text: response.data.dokter.nama_dokter
                                }
                            });
                            $form.find(".edit-poli-select2").select2("trigger", "select", {
                                data: {
                                    id: response.data.poli.kode_poli,
                                    text: response.data.poli.nama_poli
                                }
                            });
                            $form.find(".edit-penjamin-select2").select2("trigger", "select", {
                                data: {
                                    id: response.data.penjamin_id,
                                    text: response.data.penjamin.nama_penjamin
                                }
                            });
                            $form.find(".edit-instalasi").select2("trigger", "select", {
                                data: {
                                    id: response.data.instalasi,
                                    text: response.data.penjamin.instalasi
                                }
                            });
                            // $form.find('.edit-no-rm-select2').val(response.no_rm).trigger(
                            //     'change');
                            $('#editModal').modal('show');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Gagal',
                            text: 'Terjadi kesalahan server',
                            icon: 'error',
                            confirmButtonColor: 'd33',
                            confirmButtonText: 'OK'
                        })
                    }
                });
            });

            $('#editForm').submit(function(e) {
                e.preventDefault();
                const data = new FormData(this);
                const id = $(this).data('id');
                $.ajax({
                    type: 'POST',
                    url: '{{ url('kunjungan') }}' + '/' + id,
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#2592e6',
                                confirmButtonText: 'OK'
                            })
                            $('#editModal').modal('hide');
                            $("#editForm")[0].reset();
                            $('.main-table').DataTable().ajax.reload();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Gagal',
                            text: 'Terjadi kesalahan server',
                            icon: 'error',
                            confirmButtonColor: 'd33',
                            confirmButtonText: 'OK'
                        })
                    }
                });
            });
        });
    </script>
@endPushOnce
