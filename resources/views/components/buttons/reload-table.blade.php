@props([
    'variant' => 'secondary',
    'text' => 'Muat Ulang Tabel',
])

<button class="btn btn-{{ $variant }} reload-table me-2" type="button">
    <i class="ti ti-refresh me-1"></i>
    {{ $text }}
</button>

@pushOnce('scripts')
    <script>
        $(function() {
            $('.reload-table').on('click', function() {
                $('.main-table').DataTable().ajax.reload();
            });
        });
    </script>
@endPushOnce