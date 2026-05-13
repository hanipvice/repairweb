@extends('adminlte::page')

@section('title', 'Add Checkbook')
@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Checkbook Input</h1>
@stop

@section('content')
    <div class="card">
        {{--
        <div class="card-header">
            <h3 class="card-title">Checkbook</h3>
        </div>
        --}}
        <!-- /.card-header -->
        <form method="post" action="{{ route('checkbook.store') }}"  id="form_block_validator" class="px-3 py-3">
            @csrf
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
                    <x-adminlte-date-range name="check_in_date" required label="Check In Date" igroup-size="sm"
                        :config="$config" fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <a href="javascript:void(0)" onclick="$('#check_in_date').val('')" style="pointer: cursor;">clear</a>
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
                    <x-adminlte-date-range name="target_date_completion" required label="Target Date of Completion" igroup-size="sm"
                        :config="$config" fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <a href="javascript:void(0)" onclick="$('#target_date_completion').val('')" style="pointer: cursor;">clear</a>
                            </div>
                        </x-slot>
                    </x-adminlte-date-range>

                    <div class="row col-md-12">
                        <div class="col-md-6">
                            <div class="form-group col-md-12">
                                <label for="product"> Find Product</label>
                                <div class="input-group input-group-prepend">
                                    <select class="cari form-control"  required name="idAllProduct" id="idAllProduct"></select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <textarea id="autosize" style="white-space: pre-wrap; resize:none; text-align: left;" class="form-control" cols="50" rows="9" disabled name="Note">
                            </textarea>                   
                            </div>                   
                        </div>
                        <div class="col-md-6">      
                            <x-adminlte-select2 label="Type" name="type_id" fgroup-class="col-md-12" required
                                placeholder="-Choose Type-">
                                <option value="">-Choose Type-</option>
                                @foreach ($listType as $type)
                                    <option @if (old('type_id') == $type->id) selected @endif value="{{ $type->id }}">
                                        {{ $type->type_unit }}</option>
                                @endforeach
                            </x-adminlte-select2>                                    

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Problem Description</label>
                                    <textarea name="problem_desc" required style="resize: none;" class="form-control" rows="2" placeholder="Problem Description"></textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Action Plan</label>
                                    <textarea name="action_plan" required style="resize: none;" class="form-control" rows="2" placeholder="Action Plan"></textarea>
                                </div>
                            </div>
                        </div>
                    </div> 
                        
                    <x-adminlte-select2 label="Received By" name="received_by_id" fgroup-class="col-md-6" required
                        placeholder="-Choose Received By-">
                        <option value="">-Choose Received By-</option>
                        @foreach ($listOfficers as $officer)
                            <option @if (old('officer_id') == $officer->id) selected @endif value="{{ $officer->id }}">
                                {{ $officer->staff_name }}</option>
                        @endforeach
                    </x-adminlte-select2>                                    

                    <x-adminlte-select2 label="Sales Account" required name="officer_id" fgroup-class="col-md-6"
                        placeholder="-Choose Sales Account-">
                        <option value="">-Choose Sales Account-</option>
                        @foreach ($listSales as $sales)
                            <option @if (old('officer_id') == $sales->id) selected @endif value="{{ $sales->id }}">
                                {{ $sales->staff_name }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="Warranty Status" required name="warranty_status_id" fgroup-class="col-md-6"
                        placeholder="">
                        <option value="">-Choose Warranty Status-</option>
                        @foreach ($listWStatus as $wstat)
                            <option @if (old('warranty_status_id') == $wstat->id) selected @endif value="{{ $wstat->id }}">
                                {{ $wstat->status }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="Repair Category" required name="repair_category_id" fgroup-class="col-md-6"
                        placeholder="">
                        <option value="">-Choose Repair Category-</option>
                        @foreach ($listRepairCategory as $repaircat)
                            <option @if (old('repair_category_id') == $repaircat->id) selected @endif value="{{ $repaircat->id }}">
                                {{ $repaircat->category }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="Repair Status" required name="repair_status_id" fgroup-class="col-md-6"
                        placeholder="">
                        <option value="">-Choose Repair Status-</option>
                        @foreach ($listRepairStatus as $repairstat)
                            <option @if (old('repair_status_id') == $repairstat->id) selected @endif value="{{ $repairstat->id }}">
                                {{ $repairstat->status }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-select2 label="Work Order Status" required name="work_order_status_id" fgroup-class="col-md-6"
                        placeholder="">
                        <option value="">-Choose Work Order Status-</option>
                        @foreach ($listWOStatus as $wostat)
                            <option @if (old('work_order_status_id') == $wostat->id) selected @endif value="{{ $wostat->id }}">
                                {{ $wostat->status }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <div class="col-md-12">
                        <i><b>Attention</b>: these fields highlighted by light blue background are required</i>
                    </div>
                </div>
                {{--
                <x-adminlte-input name="battery" label="Additional Battery SN" placeholder="Additional Battery SN"
                    fgroup-class="col-md-6"/> 

                <x-adminlte-input name="adaptor" label="Additional Adaptor" placeholder="Additional Adaptor"
                    fgroup-class="col-md-6"/>          
                --}}
                <x-adminlte-input name="arccountsplicer" label="Arc Count Splicer" placeholder="Arc Count Splicer" fgroup-class="col-md-6" />

                <x-adminlte-input name="others" label="OTHERS" placeholder="OTHERS" fgroup-class="col-md-6" />

                <x-adminlte-input name="pic_name" label="PIC Name" placeholder="PIC Name" fgroup-class="col-md-6" />

                <x-adminlte-input name="pic_no" label="PIC Mobile No" placeholder="PIC Mobile No" fgroup-class="col-md-6" />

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
                <x-adminlte-date-range name="date_departure" label="Date of Departure to Principal" igroup-size="sm" :config="$config"
                    fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#date_departure').val('')" style="pointer: cursor;">clear</a>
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
                <x-adminlte-date-range name="date_arrival" label="Date of Arrival from Principal" igroup-size="sm" :config="$config"
                    fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#date_arrival').val('')" style="pointer: cursor;">clear</a>
                        </div>
                    </x-slot>
                </x-adminlte-date-range>

                <x-adminlte-input name="proggress_remark" label="Progress Remark" placeholder="Progress Remark"
                    fgroup-class="col-md-6" />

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
                <x-adminlte-date-range name="actual_date_completion" label="Actual Date of Completion" igroup-size="sm"
                    :config="$config" fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#actual_date_completion').val('')" style="pointer: cursor;">clear</a>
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
                <x-adminlte-date-range name="check_out_date" label="Check Out Date" igroup-size="sm" :config="$config"
                    fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#check_out_date').val('')" style="pointer: cursor;">clear</a>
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
                <x-adminlte-date-range name="work_order_approved_date" label="WO Approved Date" igroup-size="sm" :config="$config"
                    fgroup-class="col-md-6">
                    <x-slot name="appendSlot">
                        <div class="input-group-text bg-dark">
                            <a href="javascript:void(0)" onclick="$('#work_order_approved_date').val('')" style="pointer: cursor;">clear</a>
                        </div>
                    </x-slot>
                </x-adminlte-date-range>

                <x-adminlte-select2 label="Payment Status" name="payment_status_id" fgroup-class="col-md-6"
                    placeholder="-Choose Payment Status-">
                    <option value="0">-Choose Payment Status-</option>
                    <option value="1">Completed</option>
                    <option value="2">Not Completed</option>
                </x-adminlte-select2>
            </div>
            <div class="row form-group tw-flex tw-justify-end">
                <x-adminlte-button label="Save" type="submit"  value="Validate" theme="primary" icon="far fa-paper-plane" />
            </div>
    </div>
    </form>
    <!-- /.card-body -->
@stop

@section('css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">

@stop

@section('js')
<script type="text/javascript" src="{{ asset('vendors/select2/js/select2.js') }}"></script>

    <script>
        console.log('Hi!');
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#check_in_date').val('');
            $('#target_date_completion').val('');
            $('#date_departure').val('');
            $('#date_arrival').val('');
            $('#actual_date_completion').val('');
            $('#check_out_date').val('');
            $('#work_order_approved_date').val('');
            $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });
        });
    </script> 
    <script type="text/javascript">
        $('.cari').select2({
            placeholder: 'Find Product...',
            ajax: {
            url: '../cariproduct',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                results:  $.map(data, function (item) {
                    return {
                    text: item.serialnumber,
                    id: item.id
                    }
                })
                };
            },
            cache: true
            }
        });
        $('.cari').on('select2:select', function (e) {
            var id = $('.cari').val();
            if (id > 0)
            {
                $.ajax({
                    type: "POST",
                    url:"../getproductinformation",
                    data:{
                        id:id
                    },
                    dataType: "json",
                    success: function (response) {
                        $('#autosize').text(response);
                    }
                });
            }
        });
    </script>
@stop
