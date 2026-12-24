@extends('adminlte::page')

@section('title', 'Stok Sparepart')

@section('content_header')
    <h1>Stok Sparepart</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <a href="{{ route('sparepart.perlu-dipesan') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-shopping-cart mr-1" aria-hidden="true"></i> Perlu Dipesan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="tabel-stok">
                    <thead>
                        <tr>
                            <th>Nama Part</th>
                            <th>Merek</th>
                            <th>Model Cocok</th>
                            <th>Berseri</th>
                            <th>Sisa</th>
                            <th>Dipesan</th>
                            <th>Batas Minimum</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarJenis as $jenis)
                            <tr class="{{ $jenis->menipis ? 'table-warning' : '' }}">
                                <td>{{ $jenis->nama }}</td>
                                <td>{{ $jenis->brand ?? '-' }}</td>
                                <td>{{ $jenis->model_cocok ?? '-' }}</td>
                                <td>{{ $jenis->berseri ? 'Ya' : 'Tidak' }}</td>
                                <td>{{ $jenis->sisa }}</td>
                                <td>{{ $jenis->dipesan }}</td>
                                <td>{{ $jenis->batas_minimum ?? '-' }}</td>
                                <td>
                                    @if ($jenis->menipis)
                                        <span class="badge badge-warning">Menipis</span>
                                    @endif
                                </td>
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
            $('#tabel-stok').DataTable({
                pageLength: 100,
                order: [[0, 'asc']]
            });
        });
    </script>
@stop
