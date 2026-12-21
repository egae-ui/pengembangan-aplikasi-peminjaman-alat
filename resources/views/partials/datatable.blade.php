{{--
    Memuat DataTables untuk semua <table class="data-table"> di halaman.
    Variabel: $export (bool) = tampilkan tombol Salin / Excel / PDF / Cetak.
    Pustaka tombol ekspor cukup besar, jadi hanya dimuat jika $export = true.
--}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/datatable.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('vendor/datatables/jquery-1.12.4.js') }}"></script>
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    @if (! empty($export))
        <script src="{{ asset('vendor/datatables/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/jszip.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/pdfmake.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/vfs_fonts.js') }}"></script>
        <script src="{{ asset('vendor/datatables/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('vendor/datatables/buttons.print.min.js') }}"></script>
    @endif
    <script src="{{ asset('js/datatable-init.js') }}"></script>
@endpush
