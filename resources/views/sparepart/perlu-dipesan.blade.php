@extends('adminlte::page')

@section('title', 'Sparepart Perlu Dipesan')

@section('content_header')
    <h1>Sparepart Perlu Dipesan</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('sparepart.stok') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Stok Sparepart
                </a>
            </div>

            <p class="text-muted">
                Sisa sudah mencapai batas minimum dan belum ada unit yang sedang dipesan.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-perlu-dipesan">
                    <thead>
                        <tr>
                            <th>Nama Part</th>
                            <th>Merek</th>
                            <th>Model Cocok</th>
                            <th>Sisa</th>
                            <th>Batas Minimum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarJenis as $jenis)
                            <tr>
                                <td>{{ $jenis->nama }}</td>
                                <td>{{ $jenis->brand ?? '-' }}</td>
                                <td>{{ $jenis->model_cocok ?? '-' }}</td>
                                <td>{{ $jenis->sisa }}</td>
                                <td>{{ $jenis->batas_minimum }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/datatables/css/dataTables.bootstrap4.min.css') }}"/>
@stop

@section('js')
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/jquery.dataTables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('#tabel-perlu-dipesan').DataTable({
                pageLength: 100,
                order: [[0, 'asc']]
            });
        });
    </script>
@stop
