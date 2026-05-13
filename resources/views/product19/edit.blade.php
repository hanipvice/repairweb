@extends('adminlte::page')

@section('title', 'Dashboard')
@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Product Edit</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('product19.update', $dataproduct->id) }}"  id="form_block_validator" class="px-3 py-3">
            @csrf
            @method('put')
            <div class=""></div>
            <div class="row" style="padding-left: 1rem;padding-right: 1rem;margin-bottom: 1rem;">
                <div  class="row" style="background-color: #cce4ec; border-radius: .25rem; padding: 7.5px; margin-bottom: 1rem;">
                    @php
                        $config = [
                            'singleDatePicker' => true,
                            'showDropdowns' => true,
                            'startDate' => 'js:moment()',
                            'minYear' => 2000,
                            'maxYear' => "js:parseInt(moment().format('YYYY'),10)+10",
                            'cancelButtonClasses' => 'btn-danger',
                            'locale' => ['format' => 'DD-MMM-YYYY'],
                            'autoApply' => true,
                        ];
                    @endphp
                    <x-adminlte-date-range name="incoming_date" required label="Incoming Date" igroup-size="sm"
                        :config="$config" fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <a href="javascript:void(0)" onclick="$('#incoming_date').val('')" style="pointer: cursor;">clear</a>
                            </div>
                        </x-slot>
                    </x-adminlte-date-range>
                    
                    <x-adminlte-input required value="{{ $dataproduct->MERK }}" name="merk" label="MERK" placeholder="MERK"
                        fgroup-class="col-md-6"/> 

                    <x-adminlte-select2 value="{{ $dataproduct->nama_item_id }}" label="NAMA ITEM" required 
                        name="nama_item_id" fgroup-class="col-md-6"
                        placeholder="">
                        <option value="">-Choose Nama Item-</option>
                            @foreach ($listNamaItem as $namaitem)
                            <option 
                                @if (old('nama_item_id') == $namaitem->id) 
                                    selected 
                                @elseif ($dataproduct->nama_item_id == $namaitem->id)
                                    selected 
                                @endif
                                value="{{ $namaitem->id }}">{{ $namaitem->nama_item }}                                
                            </option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-input required value="{{ $dataproduct->{'Serial Number'} }}" name="serial_number" label="Serial Number" placeholder="Serial Number"
                        fgroup-class="col-md-6"/> 

                    <x-adminlte-input required value="{{ $dataproduct->{'AC Adapter'} }}" name="ac_adapter" label="AC Adapter" placeholder="AC Adapter"
                        fgroup-class="col-md-6"/> 

                    <x-adminlte-input required value="{{ $dataproduct->{'Battery'} }}" name="battery" label="Battery" placeholder="Battery"
                        fgroup-class="col-md-6"/> 

                    <x-adminlte-input required value="{{ $dataproduct->{'Fiber Cleaver'} }}" name="fiber_cleaver" label="Fiber Cleaver" placeholder="Fiber Cleaver"
                        fgroup-class="col-md-6"/> 

                    <x-adminlte-input required value="{{ $dataproduct->{'QR Code'} }}" name="qr_code" label="QR Code" placeholder="QR Code"
                        fgroup-class="col-md-6"/> 

                    <div class="col-md-12">
                        <i><b>Attention</b>: these fields highlighted by light blue background are required</i>
                    </div>
                </div>

                <x-adminlte-input value="{{ $dataproduct->PID }}" name="pid" label="PID" placeholder="PID"
                    fgroup-class="col-md-6"/> 

                @php
                    $config = [
                        'singleDatePicker' => true,
                        'showDropdowns' => true,
                        'startDate' => 'js:moment()',
                        'minYear' => 2000,
                        'maxYear' => "js:parseInt(moment().format('YYYY'),10)+10",
                        'cancelButtonClasses' => 'btn-danger',
                        'locale' => ['format' => 'DD-MMM-YYYY'],
                        'autoApply' => true,
                    ];
                @endphp
                <x-adminlte-date-range name="delivery_date" label="Delivery Date" igroup-size="sm"
                    :config="$config" fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#delivery_date').val('')" style="pointer: cursor;">clear</a>
                        </div>
                    </x-slot>
                </x-adminlte-date-range>

                @php
                    $config = [
                        'singleDatePicker' => true,
                        'showDropdowns' => true,
                        'startDate' => 'js:moment()',
                        'minYear' => 2000,
                        'maxYear' => "js:parseInt(moment().format('YYYY'),10)+10",
                        'cancelButtonClasses' => 'btn-danger',
                        'locale' => ['format' => 'DD-MMM-YYYY'],
                        'autoApply' => true,
                    ];
                @endphp
                <x-adminlte-date-range name="warranty_date" label="Warranty Date" igroup-size="sm"
                    :config="$config" fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#warranty_date').val('')" style="pointer: cursor;">clear</a>
                        </div>
                    </x-slot>
                </x-adminlte-date-range>

                <x-adminlte-input value="{{ $dataproduct->MITRA }}" name="mitra" label="MITRA" placeholder="MITRA"
                    fgroup-class="col-md-6"/> 
            </div>
            <div class="row form-group tw-flex tw-justify-end">
                <x-adminlte-button label="Save" type="submit"  value="Validate" theme="primary" icon="far fa-paper-plane" />
            </div>
    </div>
    </form>
    <!-- /.card-body -->
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
@stop

@section('js')
    <script>
        console.log('Hi!');
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#incoming_date').val('{!! $dataproduct->{"Incoming Date"} !!}');
            $('#delivery_date').val('{!! $dataproduct->{"Delivery Date"} !!}');
            $('#warranty_date').val('{!! $dataproduct->{"Warranty Date"} !!}');
        });
    </script> 
@stop
