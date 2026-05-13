@extends('adminlte::master')

@section('title', 'Helpdesk')
@section('plugins.Select2', true)
@section('adminlte_css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/sweetalert/css/sweetalert2.min.css') }}"/>
    @stack('css')
    @yield('css')
@stop

@section('adminlte_js')
    <script type="text/javascript" src="{{ asset('vendors/sweetalert/js/sweetalert2.min.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            console.log({!! $errors !!});
            
            console.log({!! $errors->count() !!});
            var error = {!! $errors->count() !!};

            if (error == 0)
            {
                var tab = '{!! $tab !!}';
                var info = '{!! $info !!}';
                if (tab == 'warranty')
                {
                    console.log(info);
                    if (info != '')
                    {
                        //$('#autosize').text(info);
                        $('a[href="#custom-tabs-one-warranty"]')[0].click();
                        $("#autosize").val(info.replace(/"/g, "").replace(/br/g, "\r\n"));
                    }
                }
                else
                {                    
                    $('a[href="#custom-tabs-one-service"]')[0].click();
                    if (info == 'notfound')
                    {
                        swal("Tool tidak ditemukan!", "");
                    }
                    else if (info == 'exist')
                    {
                        swal("Data anda sudah masuk!", "status: in Process");
                    }
                    else
                    {
                        swal("Service Request Sent!", "", "success"); 
                    }
                }
            }
            else
            {
                var tab = '{!! $errors->first("tab") !!}';
                if (tab == 'warranty')
                {
                    $('a[href="#custom-tabs-one-warranty"]')[0].click();
                }
                else
                {
                    //console.log('{!! $errors->has("g-recaptcha-response") !!}');
                    $('a[href="#custom-tabs-one-service"]')[0].click();
                    //swal("Service Request Sent!", "", "success");
                    //swal("Data anda sudah masuk!", "status: in Process");
                }
            }

            $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });
        });
    </script>
   <!-- Include script -->
   {!! htmlScriptTagJsApi() !!}
   <script type="text/javascript">
        $('.cari').select2({
            placeholder: 'Find Company...',
            ajax: {
            url: '../caricompany',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                results:  $.map(data, function (item) {
                    return {
                    text: item.mitra,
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

@section('classes_body'){{ 'helpdesk-page' }}@stop

@section('body')

    <div class="helpdesk-box" >
        {{-- Logo --}}
        <div class="helpdesk-logo">
            <a href="https://telemedia.id/">
                <img src="{{ asset(config('adminlte.logo_img')) }}" height="50">
                {!! '<b>Customer</b> Support' !!}
            </a>
        </div>

        <div class="col-12 col-sm-12">
            <div class="card card-primary card-tabs">
                <div class="card-header p-0 pt-1" style="background-color: #17a2b8;">
                    <ul class="nav nav-tabs" id="custom-tabs-one-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="custom-tabs-one-warranty-tab" data-toggle="pill" href="#custom-tabs-one-warranty" role="tab" aria-controls="custom-tabs-one-warranty" aria-selected="false">Warranty</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="custom-tabs-one-service-tab" data-toggle="pill" href="#custom-tabs-one-service" role="tab" aria-controls="custom-tabs-one-service" aria-selected="false">Service</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="custom-tabs-one-tabContent">
                        <div class="tab-pane fade active show" id="custom-tabs-one-warranty" role="tabpanel" aria-labelledby="custom-tabs-one-warranty-tab">
                        <form method="post" action="{{ route('helpdesk.warrantygcaptcha') }}"  id="form_block_validator" class="px-3 py-3">
                            @csrf
                            <div class="row">
                                <div class="row col-md-12">
                                    <div class="col-md-6">
                                        {{--
                                        <div class="form-group col-md-12">
                                            <label for="company">Company</label>
                                            <div class="input-group input-group-prepend">
                                                <select class="cari form-control" name="idcompanywarranty" id="idcompanywarranty"></select>
                                            </div>
                                        </div>
                                        --}}

                                        <x-adminlte-input name="mitra" required label="Name or Company" placeholder="Enter Name or Company" fgroup-class="col-md-12" />
                                        
                                        <x-adminlte-input name="serialnumber" required label="Serial Number" placeholder="Enter Serial Number" fgroup-class="col-md-12" />
                                        
                                        <!-- Google reCaptcha v2 -->
                                        <div class="form-group col-md-12" style="margin-bottom: 0;">
                                            {!! htmlFormSnippet() !!}
                                            @if($errors->has('g-recaptcha-response') && $errors->has('warranty'))
                                            <div>
                                                <small class="text-danger">{{ $errors->first('g-recaptcha-response') }}</small>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-adminlte-button label="Find" type="submit"  value="Validate" theme="primary" icon="far fa-paper-plane" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">      
                                    
                                        <div class="col-md-12">
                                            <textarea id="autosize" style="white-space: pre-wrap; resize:none; text-align: left;" class="form-control" cols="50" rows="12" disabled name="Note">
                                            
                                            </textarea>                   
                                        </div>
                                    </div>
                                </div>                             
                            </div>
                        </form>                    
                        </div>
                        <div class="tab-pane fade" id="custom-tabs-one-service" role="tabpanel" aria-labelledby="custom-tabs-one-service-tab">
                        <form method="post" action="{{ route('helpdesk.servicegcaptcha') }}"  id="form_block_validator" class="px-3 py-3">
                            @csrf
                            <div class="row">
                                <div class="row col-md-12">
                                    <div class="col-md-6">
                                        <x-adminlte-input name="mitraservice" required label="Name or Company" placeholder="Enter Name or Company" fgroup-class="col-md-12" />

                                        <x-adminlte-input name="serialnumberservice" required label="Serial Number" placeholder="Enter Serial Number" fgroup-class="col-md-12" />

                                        <x-adminlte-input name="picname" required label="PIC Name" placeholder="Enter PIC Name" fgroup-class="col-md-12" />

                                    </div>
                                    <div class="col-md-6">      
                                        <x-adminlte-input name="picmobile" required label="PIC Mobile No." placeholder="Enter PIC Mobile No." fgroup-class="col-md-12" />
                                        
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Problem Description</label>
                                                <textarea name="problem_desc" required style="resize: none;" class="form-control" rows="2" placeholder="Enter Problem Description"></textarea>
                                            </div>
                                        </div>
                                        <!-- Google reCaptcha v2 -->
                                        <div class="form-group col-md-12" style="margin-bottom: 0;">
                                            {!! htmlFormSnippet() !!}
                                            @if($errors->has('g-recaptcha-response') && $errors->has('service'))
                                            <div>
                                                <small class="text-danger">{{ $errors->first('g-recaptcha-response') }}</small>
                                            </div>
                                            @endif                                            
                                        </div>
                                        
                                        <div class="form-group col-md-12">
                                            <x-adminlte-button label="Submit" type="submit"  value="Validate" theme="primary" icon="far fa-paper-plane" />
                                        </div>                                    
                                    </div>
                                </div>                             
                            </div>
                        </form> 
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@stop

