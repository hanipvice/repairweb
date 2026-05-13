@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Warranty Status Edit</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('warrantystat.update', $datawarrantystat->id) }}" class="px-3 py-3">
            @csrf
            @method('put')
            <div class="">
                <div class="row">
                    <x-adminlte-input value="{{ $datawarrantystat->status }}" name="warranty_status_id"
                        label="WARRANTY STATUS" placeholder="Warranty Status" fgroup-class="col-md-12" />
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
