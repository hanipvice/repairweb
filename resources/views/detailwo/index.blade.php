@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Detail Work Order</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="">
            <h3 class="card-title">Detail Work Order Table</h3>

        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height: 440px;">
            <div class="card-tools">
                <div class="row">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="m-2">
                                <button type="submit" class="btn btn-primary far fa-plus-square">
                                    <a href="{{ route('type.create') }}" class="text-white">
                                        Add Data
                                    </a>
                                </button>
                            </div>
                            <div class="m-2">
                                <a href="{{ route('type.export') }}" class="btn btn-primary fas fa-print">
                                    Export
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <table class="table table-head-fixed text-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Unit Type</th>
                        <th>Dibuat di tanggal</th>
                        <th>Terakhir di update</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listtype as $type)
                        <tr>
                            <td>{{ $type->id }}</td>
                            <td>{{ $type->type_unit }}</td>
                            <td>{{ $type->created_at }}</td>
                            <td>{{ $type->updated_at }}</td>
                            <td class="row">
                                <form action="{{ route('type.destroy', $type->id) }}" method="POST"
                                    class="mr-2">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash-alt "></i>
                                    </button>
                                </form>
                                <a class="btn btn-warning" href="{{ route('type.edit', $type->id) }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card-footer -->
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script>
        console.log('Hi!');
    </script>
@stop
