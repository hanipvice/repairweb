@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Position Input</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('position.store') }}" class="px-3 py-3">
            @csrf
            <div class="">
                <div class="row">
                    <x-adminlte-input name="position_id" label="POSITION" placeholder="Position"
                        fgroup-class="col-md-12" />
                </div>
                <div class="d-flex justify-content-end">
                    <x-adminlte-button label="Submit" type="submit" theme="primary" icon="far fa-paper-plane" />
                </div>
            </div>
        </form>
        <!-- /.card-body -->
    </div>
    <!-- /.card-footer -->
@stop
