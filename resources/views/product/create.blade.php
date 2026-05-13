@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Product Input</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="height: 80px;">
            <h3 class="card-title">Product</h3>
        </div>
        <!-- /.card-header -->
        <form method="post" action="{{ route('product.store') }}" class="px-3 py-3">
            @csrf
            <div class="">
                <div class="row">
                    <x-adminlte-input value="{{ old('unit_sn') }}" name="unit_sn" label="UNIT SN" placeholder="Unit SN"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ old('battery_sn') }}" name="battery_sn" label="BATTERY SN"
                        placeholder="Battery SN" fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ old('adaptor') }}" name="adaptor" label="ADAPTOR" placeholder="Adaptor"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ old('model') }}" name="model" label="MODEL" placeholder="Model"
                        fgroup-class="col-md-6" />

                    @php
                        $config = [
                            'singleDatePicker' => true,
                            'showDropdowns' => true,
                            'startDate' => 'js:moment()',
                            'minYear' => 2000,
                            'maxYear' => "js:parseInt(moment().format('YYYY'),10)+10",
                            'timePicker' => true,
                            'timePicker24Hour' => true,
                            'timePickerSeconds' => true,
                            'cancelButtonClasses' => 'btn-danger',
                            'locale' => ['format' => 'YYYY-MM-DD HH:mm:ss'],
                        ];
                    @endphp
                    <x-adminlte-date-range name="warranty_exp_date" label="WARRANTY EXP DATE" igroup-size="sm"
                        :config="$config" fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-date-range>

                    <x-adminlte-input value="{{ old('others') }}" name="others" label="OTHERS" placeholder="Others"
                        fgroup-class="col-md-6" />

                    @php
                        $config = [
                            'singleDatePicker' => true,
                            'showDropdowns' => true,
                            'startDate' => 'js:moment()',
                            'minYear' => 2000,
                            'maxYear' => "js:parseInt(moment().format('YYYY'),10)+10",
                            'timePicker' => true,
                            'timePicker24Hour' => true,
                            'timePickerSeconds' => true,
                            'cancelButtonClasses' => 'btn-danger',
                            'locale' => ['format' => 'YYYY-MM-DD HH:mm:ss'],
                        ];
                    @endphp
                    <x-adminlte-date-range name="check_in_date" label="CHECK IN DATE" igroup-size="sm" :config="$config"
                        fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-date-range>

                    <x-adminlte-select2 label="RECIEVED BY" name="officer_id" fgroup-class="col-md-6"
                        placeholder="-Choose Reciever-">
                        <option value="">-Choose Reciever-</option>
                        @foreach ($listReciever as $reciever)
                            <option @if (old('officer_id') == $reciever->id)
                                selected
                                @endif value="{{ $reciever->id }}">{{ $reciever->staff_name }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="BRAND" name="brand_id" fgroup-class="col-md-6"
                        placeholder="-Choose Brands-">
                        <option value="">-Choose Brands-</option>
                        @foreach ($listBrand as $brand)
                            <option @if (old('brand_id') == $brand->id)
                                selected
                                @endif value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="TYPE" name="type_id" fgroup-class="col-md-6"
                        placeholder="-Choose Type-">
                        <option value="">-Choose Type-</option>
                        @foreach ($listType as $type)
                            <option @if (old('type_id') == $type->id)
                                selected
                                @endif value="{{ $type->id }}">{{ $type->type_unit }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select label="STATUS" name="status" fgroup-class="col-md-6"
                        placeholder="-Choose Status-">
                        <option value="">-Choose Status-</option>
                        <option value="Demo">Demo</option>
                        <option value="Stock">Stock</option>
                        <option value="Spare Part">Spare Part</option>
                    </x-adminlte-select>

                    <x-adminlte-select2 label="WARRANTY STATUS" name="warranty_status" fgroup-class="col-md-6"
                        placeholder="-Choose Warranty Status-">
                        <option value="">-Choose Warranty Status-</option>
                        @foreach ($listWarrantystat as $warrantystat)
                            <option @if (old('warranty_status') == $warrantystat->id)
                                selected
                                @endif value="{{ $warrantystat->id }}">{{ $warrantystat->status }}</option>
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
