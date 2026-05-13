@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Unit</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="">
            <h3 class="card-title">Unit Table</h3>

        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height: 440px;">
            <div class="card-tools">
                <div class="row">
                    <div class="col-13">
                        <div class="d-flex align-items-center">
                            <div class="m-3">
                                <a> Brands
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('brand.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-2">
                                <a> Unit Types
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('type.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-2">
                                <a> Officers
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('officer.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-2">
                                <a> Positions
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('position.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-2">
                                <a> Repair Category
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('repaircat.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-2">
                                <a> Repair Status
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('repairstat.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-2">
                                <a> Warranty Status
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('warrantystat.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                            <div class="m-3">
                                <a> WO Status
                                    <button type="submit" class="btn btn-primary far fa-plus-square">
                                        <a href="{{ route('wostat.create') }}" class="text-white">
                                            Add Data
                                        </a>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
