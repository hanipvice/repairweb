@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Repair Status Edit</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('repairstat.update', $datarepairstat->id) }}" class="px-3 py-3">
            @csrf
            @method('put')
            <div class="">
                <div class="row">
                    <x-adminlte-input value="{{ $datarepairstat->status }}" name="repair_status_id" label="REPAIR STATUS"
                        placeholder="Repair Status" fgroup-class="col-md-12" />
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
