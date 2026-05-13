@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Warranty Status Input</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('warrantystat.store') }}" class="px-3 py-3">
            @csrf
            <div class="">
                <div class="row">
                    <x-adminlte-input name="warranty_status_id" label="WARRANTY STATUS" placeholder="Warranty Status"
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
