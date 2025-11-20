@props([
    'variant' => 'success',
    'text' => 'Tambah Data',
])

<button class="btn btn-{{ $variant }} add-data me-2" type="button">
    <i class="ti ti-circle-plus me-1"></i>
    {{ $text }}
</button>

@pushOnce('scripts')
    <script>
        $(function() {
            $('.add-data').on('click', function() {
                $('#createModal').modal('show');
            });
        });
    </script>
@endPushOnce