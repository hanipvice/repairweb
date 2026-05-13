@extends('adminlte::page')

@section('title', 'Add Loanbook')
@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Loanbook Input</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('loanbook.store') }}"  id="form_block_validator" class="px-3 py-3">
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
                    <x-adminlte-date-range name="peminjam_date" required label="Tgl. Peminjaman" igroup-size="sm"
                        :config="$config" fgroup-class="col-md-6">
                        <x-slot name="appendSlot">
                            <div class="input-group-text bg-dark">
                                <a href="javascript:void(0)" onclick="$('#peminjam_date').val('')" style="pointer: cursor;">clear</a>
                            </div>
                        </x-slot>
                    </x-adminlte-date-range>
                    
                    <x-adminlte-input name="peminjam" required label="Peminjam" placeholder="Peminjam" fgroup-class="col-md-6" />

                    <div class="row col-md-12">
                        <div class="col-md-6">
                            <div class="form-group col-md-12">
                                <label for="product"> Find Product</label>
                                <div class="input-group input-group-prepend">
                                    <select class="cari form-control"  required name="idAllProduct" id="idAllProduct"></select>
                                </div>
                            </div>
                            <div class="col-md-12" style="margin-bottom: 10px;">
                                <textarea id="autosize" style="white-space: pre-wrap; resize:none; text-align: left;" class="form-control" cols="50" rows="9" disabled name="Note">
                                </textarea>                   
                            </div> 
                            
                            <x-adminlte-select2 label="Type" name="type_id" fgroup-class="col-md-12" required
                                placeholder="-Choose Type-">
                                <option value="">-Choose Type-</option>
                                @foreach ($listType as $type)
                                    <option @if (old('type_id') == $type->id) selected @endif value="{{ $type->id }}">
                                        {{ $type->type_unit }}</option>
                                @endforeach
                            </x-adminlte-select2> 
                        </div>
                        <div class="col-md-6">  
                            <x-adminlte-input name="pengirim" required label="PIC Pengirim" placeholder="PIC Pengirim" fgroup-class="col-md-12" />

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Kelengkapan</label>
                                    <textarea name="kelengkapan" required style="resize: none;" class="form-control" rows="8" placeholder="Kelengkapan"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
               
                    <div class="col-md-12">
                        <i><b>Attention</b>: these fields highlighted by light blue background are required</i>
                    </div>
                </div>
                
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
            $('#peminjam_date').val('');
            $('#peminjam').val('');
            $('#pengirim').val('');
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
            url: '../cariproductloan',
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
