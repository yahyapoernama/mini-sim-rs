<div class="modal fade" id="createModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="createForm" spellcheck="false">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <span class="label">Nomor Rekam Medis</span>
                        <input type="text" class="form-control" name="no_rm"
                            placeholder="Masukkan Nomor Rekam Medis" required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Nama Pasien</span>
                        <input type="text" class="form-control" name="nama_pasien" placeholder="Masukkan Nama Pasien"
                            required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Tanggal Lahir</span>
                        <input type="date" name="tanggal_lahir" class="form-control"
                            placeholder="Masukkan Tanggal Lahir" required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Jenis kelamin</span>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option selected disabled>-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Alamat</span>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan Alamat" required></textarea>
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
<div class="modal fade" id="editModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" spellcheck="false">
                <div class="modal-header">
                    <h5 class="modal-title">Ubah Data Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <span class="label">Nomor Rekam Medis</span>
                        <input type="text" class="form-control" name="no_rm"
                            placeholder="Masukkan Nomor Rekam Medis" required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Nama Pasien</span>
                        <input type="text" class="form-control" name="nama_pasien" placeholder="Masukkan Nama Pasien"
                            required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Tanggal Lahir</span>
                        <input type="date" name="tanggal_lahir" class="form-control"
                            placeholder="Masukkan Tanggal Lahir" required>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Jenis kelamin</span>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option selected disabled>-- Pilih Jenis Kelamin --</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <span class="label">Alamat</span>
                        <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan Alamat" required></textarea>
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
            $('#createForm').submit(function(e) {
                e.preventDefault();
                const data = new FormData(this);
                $.ajax({
                    type: 'POST',
                    url: '{{ route('pasien.store') }}',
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

            $(document).on('click', '.edit-button', function() {
                const id = $(this).data('id');
                $.ajax({
                    type: 'GET',
                    url: '{{ url('pasien') }}' + '/' + id,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        console.log(response.success);
                        if (response.success) {
                            const $form = $('#editForm');
                            $form.data('id', id);
                            $form.find('input[name=no_rm]').val(response.data.no_rm);
                            $form.find('input[name=nama_pasien]').val(response.data
                                .nama_pasien);
                            $form.find('input[name=tanggal_lahir]').val(response.data
                                .tanggal_lahir);
                            $form.find('select[name=jenis_kelamin]').val(response.data
                                .jenis_kelamin);
                            $form.find('textarea[name=alamat]').html(response.data.alamat);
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
                    url: '{{ url('pasien') }}' + '/' + id,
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
                            url: '{{ url('pasien') }}' + '/' + id + '/delete',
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
        });
    </script>
@endPushOnce
