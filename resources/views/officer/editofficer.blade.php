@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Officer Edit</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('officer.update', $dataofficer->id) }}" class="px-3 py-3">
            @csrf
            @method('put')
            <div class="">
                <div class="row">
                    <x-adminlte-input value="{{ $dataofficer->staff_name }}" name="staff_name" label="STAFF NAME"
                        placeholder="Name" fgroup-class="col-md-12" />
                </div>
                <div class="row">
                    <x-adminlte-input value="{{ $dataofficer->staff_email }}" name="staff_email" label="STAFF EMAIL"
                        placeholder="Email" fgroup-class="col-md-12" />
                </div>
                <div class="row">
                    <x-adminlte-select2 value="{{ $dataofficer->position_id }}" label="POSITION" name="position_id"
                        fgroup-class="col-md-12" placeholder="-Choose Positon-">
                        <option value="">-Choose Position-</option>
                        @foreach ($listPosition as $position)
                            <option @if (old('position_id') == $position->id)
                                selected
                            @elseif ($dataofficer->position_id == $position->id)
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
