<div class="modal fade" id="createModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form id="createForm" spellcheck="false" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Kunjungan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group mb-3">
                                <span class="label">Nomor Registrasi Kunjungan</span>
                                <input type="text" class="form-control disabled" name="no_registrasikunjungan"
                                    placeholder="Masukkan Nomor Registrasi Kunjungan Medis" readonly required>
                            </div>
                            <div class="form-group mb-3">
                                <span class="label">Pasien</span>
                                <select class="create-no-rm-select2 form-control" name="no_rm"></select>
                            </div>
                            <div class="form-group mb-3">
                                <span class="label">Tanggal Kunjungan</span>
                                <input type="date" name="tanggal_kunjungan" class="form-control"
                                    placeholder="Masukkan Tanggal Kunjungan" required>
                            </div>
                            <div class="form-group mb-3">
                                <span class="label">Dokter</span>
                                <select class="create-kode-dokter-select2 form-control" name="kode_dokter"></select>
                            </div>
                            <div class="form-group mb-3">
                                <span class="label">Poli</span>
                                <select class="create-poli-select2 form-control" name="poli"></select>
                            </div>
                            <div class="form-group mb-3">
                                <span class="label">Instalasi</span>
                                <select name="instalasi" class="form-control create-instalasi-select2 select2" required>
                                    <option selected disabled>-- Pilih Instalasi --</option>
                                    <option value="Rawat Jalan">Rawat Jalan</option>
                                    <option value="IGD">IGD</option>
                                    <option value="Rawat Inap">Rawat Inap</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <span class="label">Penjamin</span>
                                <select class="create-penjamin-select2 form-control" name="penjamin_id"></select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-3">
                                <span class="label">Transaksi</span>
                                <div class="border p-2">
                                    <div class="transaksi-group">
                                        <div class="child-transaksi-group">
                                            <div class="border p-2 mb-2">
                                                <div class="form-group mb-2">
                                                    <span class="label">Nama Tindakan</span>
                                                    <input type="text" class="form-control" name="transaksi[nama_tindakan][]"
                                                        placeholder="Masukkan Nama Tindakan">
                                                </div>
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <span class="label">Harga</span>
                                                            <input type="number" class="form-control transaksi-harga"
                                                                name="transaksi[harga][]" placeholder="Masukkan Harga">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <span class="label">Qty</span>
                                                            <input type="number" class="form-control transaksi-qty"
                                                                name="transaksi[qty][]" placeholder="Masukkan Qty">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <span class="label">Subtotal</span>
                                                            <input type="number" class="form-control transaksi-subtotal disabled"
                                                                name="transaksi[subtotal][]" placeholder="Subtotal" readonly
                                                            >
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn w-100 btn-success tambah-transaksi">
                                        <i class="ti ti-circle-plus me-2"></i>
                                        Tambah Transaksi
                                    </button>
                                </div>
                                <input type="hidden" name="total_harga" value="0">
                                <div class="border p-3">
                                    <h5>Total Transaksi :</h5>
                                    <h2 class="total_transaksi">Rp. 0</h2>
                                </div>
                            </div>
                        </div>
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
            $('.add-data').on('click', function() {
                $('#createForm').find('input[name=no_registrasikunjungan]').val((new Date()).toISOString()
                    .replace(/[^0-9]/g, '').slice(0, -3)
                );
            });

            $('.select2').select2({
                theme: 'bootstrap-5',
            });

            $(".create-no-rm-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#createModal'),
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

            $(".create-kode-dokter-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#createModal'),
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

            $(".create-poli-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#createModal'),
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

            $(".create-penjamin-select2").select2({
                theme: 'bootstrap-5',
                closeOnSelect: true,
                allowClear: true,
                dropdownParent: $('#createModal'),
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

            $('#createForm').submit(function(e) {
                e.preventDefault();
                const data = new FormData(this);
                console.log(data);
                $.ajax({
                    type: 'POST',
                    url: '{{ route('kunjungan.store') }}',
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
                            $('#createModal').modal('hide');
                            $("#createForm")[0].reset();
                            $(".create-no-rm-select2").val(null).trigger('change');
                            $(".create-kode-dokter-select2").val(null).trigger('change');
                            $(".create-poli-select2").val(null).trigger('change');
                            $(".create-penjamin-select2").val(null).trigger('change');
                            $(".create-instalasi-select2").val(null).trigger('change');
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

            $(document).on('click', '.delete-button', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: "Apakah anda yakin?",
                    text: "Anda tidak dapat memulihkan data ini jika sudah terhapus!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#5f6361",
                    confirmButtonText: "Hapus",
                    cancelButtonText: "Batal",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: '{{ url('kunjungan') }}' + '/' + id + '/delete',
                            success: function(response) {
                                Swal.fire({
                                    title: 'Berhasil',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#2592e6',
                                    confirmButtonText: 'OK'
                                });
                                $('.main-table').DataTable().ajax.reload();
                            }
                        });
                    }
                });
            });

            $('.tambah-transaksi').on('click', function() {
                let html = `
                    <div class="child-transaksi-group" style="display:none">
                        <div class="border p-2 mb-2">
                            <div class="form-group mb-2">
                                <span class="label">Nama Tindakan</span>
                                <input type="text" class="form-control" name="transaksi[nama_tindakan][]"
                                    placeholder="Masukkan Nama Tindakan">
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group">
                                        <span class="label">Harga</span>
                                        <input type="number" class="form-control transaksi-harga"
                                            name="transaksi[harga][]" placeholder="Masukkan Harga">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <span class="label">Qty</span>
                                        <input type="number" class="form-control transaksi-qty"
                                            name="transaksi[qty][]" placeholder="Masukkan Qty">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <span class="label">Subtotal</span>
                                        <input type="number" class="form-control transaksi-subtotal disabled"
                                            name="transaksi[subtotal][]" placeholder="Subtotal" readonly
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $('.transaksi-group').append(html);
                $('.transaksi-group').children().last().slideDown();
            });

            $(document).on('keyup change', '.transaksi-harga', function() {
                const $form = $(this).closest('form');
                const $group = $(this).closest('.child-transaksi-group');
                if ($group.find('.transaksi-qty').val() == '') return;
                let subtotal = parseInt($(this).val()) * parseInt($group.find('.transaksi-qty').val());
                $group.find('.transaksi-subtotal').val(subtotal);
                let total = parseInt($form.find('input[name=total_harga]').val()) || 0;
                let sum = 0;
                $form.find('.transaksi-subtotal').each(function() {
                    // Get the value of the current element and parse it as a floating-point number
                    // Use `parseFloat()` or `parseInt()`, and handle potential non-numeric values 
                    // with the || 0 operator to default to zero if the value is NaN or empty.
                    let item_val = parseFloat($(this).val()) || 0;

                    // Add the numeric value to the sum
                    sum += item_val;
                });
                $form.find('input[name=total_harga]').val(sum);
                $form.find('.total_transaksi').html('Rp. ' + sum);
            });

            $(document).on('keyup change', '.transaksi-qty', function() {
                const $form = $(this).closest('form');
                const $group = $(this).closest('.child-transaksi-group');
                if ($group.find('.transaksi-harga').val() == '') return;
                let subtotal = parseInt($(this).val()) * parseInt($group.find('.transaksi-harga').val());
                $group.find('.transaksi-subtotal').val(subtotal);
                let total = parseInt($form.find('input[name=total_harga]').val()) || 0;
                let sum = 0;
                $form.find('.transaksi-subtotal').each(function() {
                    // Get the value of the current element and parse it as a floating-point number
                    // Use `parseFloat()` or `parseInt()`, and handle potential non-numeric values 
                    // with the || 0 operator to default to zero if the value is NaN or empty.
                    let item_val = parseFloat($(this).val()) || 0;

                    // Add the numeric value to the sum
                    sum += item_val;
                });
                $form.find('input[name=total_harga]').val(sum);
                $form.find('.total_transaksi').html('Rp. ' + sum);
            });
        });
    </script>
@endPushOnce
