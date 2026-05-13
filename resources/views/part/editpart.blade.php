@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Part Edit</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="height: 80px;">
            <h3 class="card-title">Part</h3>
        </div>
        <!-- /.card-header -->
        <form method="post" action="{{ route('part.store') }}" class="px-3 py-3">
            @csrf
            <div class="">
                <div class="row">
                    <x-adminlte-input name="part_name" label="PART NAME" placeholder="Name" fgroup-class="col-md-12"
                        value="{{ $datapart->part_name }}" />
                </div>
                <div class="row">
                    <x-adminlte-input name="part_price" label="PART PRICE" placeholder="Price" fgroup-class="col-md-12"
                        value="{{ $datapart->part_price }}" />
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
