@props(['id' => 'tabela-' . uniqid()])

<div class="table-responsive">
    <table id="{{ $id }}" class="table table-striped table-hover w-100">
        {{ $slot }}
    </table>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (!$.fn.dataTable.isDataTable('#{{ $id }}')) {
            $('#{{ $id }}').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json',
                }
            });
        }
    });
</script>
@endpush
