@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Work Order Input</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="height: 80px;">
            <h3 class="card-title">Work order</h3>
        </div>
        <!-- /.card-header -->
        <form method="post" action="{{ route('workorder.store') }}" class="px-3 py-3">
            @csrf
            <div class="">
                <div class="row">


                    <x-adminlte-select2 label="CHECKBOOK ID" name="checkbook_id" fgroup-class="col-md-6"
                        placeholder="-Choose Checkbook ID-">
                        <option value="">-Choose Checkbook ID-</option>
                        @foreach ($listCheckbook as $checkbookid)
                            <option @if (old('checkbook_id') == $checkbookid->id) selected @endif value="{{ $checkbookid->id }}">
                                {{ $checkbookid->id }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-input name="wo_no" label="WO NO" placeholder="Wo No" fgroup-class="col-md-6" />

                    @php
                        $config = [
                            'singleDatePicker' => true,
                            'showDropdowns' => true,
                            'startDate' => 'js:moment()',
                            'minYear' => 2000,
                            'maxYear' => "js:parseInt(moment().format('YYYY'),10)",
                            'timePicker' => true,
                            'timePicker24Hour' => true,
                            'timePickerSeconds' => true,
                            'cancelButtonClasses' => 'btn-danger',
                            'locale' => ['format' => 'YYYY-MM-DD HH:mm:ss'],
                        ];
                    @endphp
                    <x-adminlte-date-range name="wo_date" label="WO DATE" igroup-size="sm" :config="$config"
                        fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-date-range>

                    <x-adminlte-input name="company_address" label="COMPANY ADDRESS" placeholder="Company Address"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="service_price" label="SERVICE PRICE" placeholder="Service Price"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="shipment_address" label="SHIPMENT ADDRESS" placeholder="Shipment Address"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="shipment_price" label="SHIPMENT PRICE" placeholder="Shipment Price"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="insurance_price" label="INSURANCE PRICE" placeholder="Insurance Price"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="packing_price" label="PACKING PRICE" placeholder="Packing Price"
                        fgroup-class="col-md-6" />

                    <div class="col-6">
                        <label for="detail_wo">
                            DETAIL WO
                        </label>
                        <div class="row">
                            <x-adminlte-select2 name="detail_wo[]" id="detail_wo" multiple fgroup-class="col-md-12">
                                @foreach ($listPart as $part)
                                    <option @if (old('detail_wo') == $part->id) selected @endif value="{{ $part->id }}">
                                        {{ $part->part_name }}</option>
                                @endforeach
                            </x-adminlte-select2>
                        </div>
                    </div>

                    <x-adminlte-select2 label="PREPARED BY" name="officer_id" fgroup-class="col-md-6"
                        placeholder="-Choose Preparer-">
                        <option value="">-Choose Prepared By-</option>
                        @foreach ($listReciever as $reciever)
                            <option @if (old('officer_id') == $reciever->id) selected @endif value="{{ $reciever->id }}">
                                {{ $reciever->staff_name }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="SHIPMENT TYPE" name="shipment_type" fgroup-class="col-md-6"
                        placeholder="-Shipment Type-">
                        <option value="">-Choose Shipment Type-</option>
                        <option value="Pickup by Customer">Pickup by Customer</option>
                        <option value="Forwarder by Customer">Forwarder by Customer</option>
                        <option value="Forwarder by TME">Forwarder by TME</option>
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="WO STATUS" name="work_order_status_id" fgroup-class="col-md-6"
                        placeholder="-Choose WO Status-">
                        <option value="">-Choose WO Status-</option>
                        @foreach ($listWostat as $wostat)
                            <option @if (old('work_order_status_id') == $wostat->id) selected @endif value="{{ $wostat->id }}">
                                {{ $wostat->status }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-input name="approve_pic_name" label="APPROVE PIC NAME" placeholder="Name"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="approve_pic_email" label="APPROVE PIC EMAIL" placeholder="Email"
                        fgroup-class="col-md-6" />

                    <x-adminlte-input name="approve_pic_mobile" label="APPROVE PIC MOBILE" placeholder="Mobile"
                        fgroup-class="col-md-6" />

                    <x-adminlte-select2 label="INVOICE STATUS" name="invoice_status" fgroup-class="col-md-6"
                        placeholder="">
                        <option value="">-Choose Invoice Status-</option>
                        <option value="Invoice not created">Invoice not created</option>
                        <option value="Invoice created - wait approval">Invoice created - wait approval</option>
                        <option value="Invoice approved">Invoice approved</option>
                        <option value="Invoice approved - PO Already">Invoice approved - PO Already</option>
                        <option value="No Invoice - FOC">No Invoice - FOC</option>
                        <option value="No Invoice - Have PO already">No Invoice - Have PO already</option>
                        <option value="Invoice cancel">Invoice cancel</option>
                    </x-adminlte-select2>

                    <x-adminlte-input name="invoice_number" label="INVOICE NUMBER" placeholder="Invoice Number"
                        fgroup-class="col-md-6" />
                </div>
                <div class="row tw-flex tw-justify-end">
                    <x-adminlte-button label="Save" type="submit" theme="primary" icon="far fa-paper-plane" />
                </div>
            </div>
        </form>

        <!-- /.card-body -->

    </div>
    <!-- /.card-footer -->
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.min.css" rel="stylesheet" />

@stop

@section('js')
    <script>
        console.log('Hi!');
    </script>
   <!--Plugin scripts-->
 
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>

    <script type="text/javascript">
        //$.fn.select2.defaults.set("width", "50%");
        $('.cari').select2({
            placeholder: 'Cari...',
            ajax: {
            url: '/cari',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                results:  $.map(data, function (item) {
                    return {
                    text: item.customer_name,
                    id: item.id
                    }
                })
                };
            },
            cache: true
            }
        });
    </script>    
@stop
