@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>New Input</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="height: 80px;">
            <h3 class="card-title">Unit Type</h3>
        </div>
        <!-- /.card-header -->
        <form method="post" action="{{ route('type.update', $datatype->id) }}" class="px-3 py-3">
            @csrf
            @method('put')
            <div class="">
                <div class="row">
                    <x-adminlte-input value="{{ $datatype->type_unit }}" name="type_id" label="TYPE"
                        placeholder="Type" fgroup-class="col-md-12" />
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
