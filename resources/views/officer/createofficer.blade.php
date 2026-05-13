@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Officer Input</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('officer.store') }}" class="px-3 py-3">
            @csrf
            <div class="">
                <div class="row">
                    <x-adminlte-input name="staff_name" label="STAFF NAME" placeholder="Name" fgroup-class="col-md-12"
                        value="{{ old('staff_name') }}" />
                </div>
                <div class="row">
                    <x-adminlte-input name="staff_email" label="STAFF EMAIL" placeholder="Email"
                        fgroup-class="col-md-12" value="{{ old('staff_email') }}" />
                </div>
                <div class="row">
                    <x-adminlte-select2 label="POSITION" name="position_id" fgroup-class="col-md-12"
                        placeholder="-Choose Positon-">
                        <option value="">-Choose Position-</option>
                        @foreach ($listPosition as $position)
                            <option @if (old('position_id') == $position->id)
                                selected
                                @endif value="{{ $position->id }}">{{ $position->nama_jabatan }}</option>
                        @endforeach
                    </x-adminlte-select2>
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
