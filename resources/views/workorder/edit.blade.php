@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.DateRangePicker', true)
@section('plugins.Select2', true)

@section('content_header')
    <h1>Work Order Edit</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <form method="post" action="{{ route('workorder.update', $datawo->checkbook_id) }}" class="px-3 py-3">
            @csrf
            @method('put')
            <div class="">
                <div class="row" style="padding-left: 1rem;padding-right: 1rem;margin-bottom: 1rem;">
                    <div  class="row" style="background-color: #cce4ec; border-radius: .25rem; padding: 7.5px; margin-bottom: 1rem;">
                        <x-adminlte-input required value="{{ $datawo->checkbook_id }}" name="checkbook_id"
                            label="Checkbook ID" placeholder="Checkbook ID" fgroup-class="col-md-6" readonly />

                        <x-adminlte-input required value="{{ $datawo->wo_no }}" name="wo_no" label="WO No" placeholder="WO No"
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
                        <x-adminlte-date-range required value="{{ $datawo->wo_date }}" name="wo_date" label="WO Data" igroup-size="sm"
                            :config="$config" fgroup-class="col-md-6">
                            <x-slot name="appendSlot">
                                <div class="input-group-text bg-dark">
                                    <a href="javascript:void(0)" onclick="$('#wo_date').val('')" style="pointer: cursor;">clear</a>
                                </div>
                            </x-slot>
                        </x-adminlte-date-range>

                        <x-adminlte-select2 required value="{{ $datawo->prepared_by_id }}" label="Prepared By" name="prepared_by_id"
                            fgroup-class="col-md-6" placeholder="-Choose Prepared By-">
                            <option value="">-Choose Prepared By-</option>
                            @foreach ($listReciever as $reciever)
                                <option
                                    @if (old('prepared_by_id') == $reciever->id) selected
                                @elseif ($datawo->prepared_by_id == $reciever->id)
                                    selected @endif
                                    value="{{ $reciever->id }}">{{ $reciever->staff_name }}</option>
                            @endforeach
                        </x-adminlte-select2> 

                        <div class="row col-md-12">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Company Address</label>
                                    <textarea name="company_address" required style="resize: none;" class="form-control" rows="4" 
                                    placeholder="Company Address">{{ $datawo->company_address }}</textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <x-adminlte-input required id="rupiah1" value="{{ 'Rp. ' . number_format((int)$datawo->service_price,0,',','.') }}" name="service_price" label="Service Price"
                                    placeholder="Service Price" fgroup-class="col-md-12" />

                                <x-adminlte-select2 required value="{{ $wostatus->work_order_status_id }}" label="Work Order Status"
                                    name="work_order_status_id" fgroup-class="col-md-12" placeholder="">
                                    <option value="">-Choose WO Status-</option>
                                    @foreach ($listWOStatus as $wostat)
                                        <option
                                            @if (old('work_order_status_id') == $wostat->id) 
                                                selected
                                            @elseif ($wostatus->work_order_status_id == $wostat->id)
                                                selected 
                                            @endif
                                            value="{{ $wostat->id }}">{{ $wostat->status }}
                                        </option>
                                    @endforeach
                                </x-adminlte-select2>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <i><b>Attention</b>: these fields highlighted by light blue background are required</i>
                        </div>
                    </div>
                 
                    <x-adminlte-input value="{{ $datawo->shipment_address_if_different }}" name="shipment_address_if_different"
                        label="Shipment Addresss If Different" placeholder="Shipment Addresss If Different" fgroup-class="col-md-12" />
                  
                    <x-adminlte-input value="{{ $datawo->approve_pic_name }}" name="approve_pic_name"
                        label="Approve PIC Name" placeholder="Name" fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ $datawo->approve_pic_email }}" name="approve_pic_email"
                        label="Approve PIC Email" placeholder="Email" fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ $datawo->approve_pic_mobile }}" name="approve_pic_mobile"
                        label="Approve PIC Mobile" placeholder="Mobile" fgroup-class="col-md-6" />


                    <x-adminlte-input id="rupiah2" value="{{ 'Rp. ' . number_format((int)$datawo->domestic_shipment_price,0,',','.') }}" name="domestic_shipment_price" label="Domestic Shipment Price"
                        placeholder="Domestic Shipment Price" fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ $datawo->domestic_shipment_description }}" name="domestic_shipment_description" label="Domestic Shipment Description"
                        placeholder="Domestic Shipment Description" fgroup-class="col-md-6" />

                    <x-adminlte-input id="rupiah3" value="{{ 'Rp. ' . number_format((int)$datawo->foreign_shipment_price,0,',','.') }}" name="foreign_shipment_price"
                        label="Foreign Shipment Price" placeholder="Foreign Shipment Price" fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ $datawo->foreign_shipment_description }}" name="foreign_shipment_description" label="Foreign Shipment Description"
                        placeholder="Foreign Shipment Description" fgroup-class="col-md-6" />

                    <x-adminlte-select2 value="{{ $datawo->payment_status_id }}" label="Payment Status"
                        name="payment_status_id" fgroup-class="col-md-6" placeholder="">
                        <option value="0">-Choose Payment Status-</option>
                        @foreach ($listPaymentStatus as $paymentstat)
                            <option
                                @if (old('payment_status_id') == $paymentstat->id) selected
                            @elseif ($datawo->payment_status_id == $paymentstat->id)
                                selected @endif
                                value="{{ $paymentstat->id }}">{{ $paymentstat->status }}</option>
                        @endforeach
                    </x-adminlte-select2>     

                    <x-adminlte-input id="rupiah4" value="{{ 'Rp. ' . number_format((int)$datawo->total_service,0,',','.') }}" name="total_service"
                        label="Total Service  (Service Price and all shipment prices)" placeholder="Total Service" fgroup-class="col-md-12" readonly />

                    @if ($partStok['dariStok'])
                        <div class="col-md-12">
                            <p class="text-muted">Nama part yang terkunci berasal dari catatan pengambilan stok teknisi. Harganya tetap diketik di sini.</p>
                        </div>
                    @endif
                    @if ($partStok['sisa'])
                        <div class="col-md-12">
                            <div class="alert alert-warning" role="alert">Ada part yang diambil tetapi tidak muat di 4 baris part. Tidak masuk: {{ implode(', ', $partStok['sisa']) }}.</div>
                        </div>
                    @endif

                    @if ($perhatian['tanpaHarga'] || $perhatian['dikembalikan'])
                        <div class="col-md-12">
                            <div class="alert alert-warning" role="alert">
                                Periksa part sebelum quotation dicetak:
                                @foreach (array_keys($perhatian['tanpaHarga']) as $i)
                                    <div>Part {{ $i + 1 }}: belum ada harga.</div>
                                @endforeach
                                @foreach (array_keys($perhatian['dikembalikan']) as $i)
                                    <div>Part {{ $i + 1 }}: sudah dikembalikan.</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- id input harga dipakai skrip penjumlah di bawah --}}
                    @foreach ([1 => 'rupiah5', 2 => 'rupiah6', 3 => 'rupiah9', 4 => 'rupiah10'] as $no => $idHarga)
                        {{-- keterangan di luar komponen: input-group proyek ini tidak punya slot bawah --}}
                        <div class="col-md-6">
                            <x-adminlte-input value="{{ $partStok['nama'][$no - 1] }}" name="part_{{ $no }}_name" :readonly="isset($partStok['dariStok'][$no - 1])"
                                label="Part {{ $no }} Name" placeholder="Part {{ $no }} Name" />
                            @if (isset($perhatian['dikembalikan'][$no - 1]))
                                <small class="d-block text-danger mt-n2 mb-3">Part ini sudah dikembalikan; kosongkan bila tidak ditagihkan.</small>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <x-adminlte-input id="{{ $idHarga }}" value="{{ 'Rp. ' . number_format((int)$datawo->{'part_' . $no . '_price'},0,',','.') }}" name="part_{{ $no }}_price"
                                label="Part {{ $no }} Price" placeholder="Part {{ $no }} Price" />
                            @if (isset($perhatian['tanpaHarga'][$no - 1]))
                                <small class="d-block text-danger mt-n2 mb-3">Perlu harga, kalau tidak part ini tidak akan tercetak di quotation.</small>
                            @endif
                        </div>
                    @endforeach


                    <x-adminlte-input id="rupiah7" value="{{ 'Rp. ' . number_format((int)$datawo->total_parts,0,',','.') }}" name="total_parts"
                        label="Total Parts Price" placeholder="Total Parts Price" fgroup-class="col-md-6" readonly />

                    <x-adminlte-input id="rupiah8" value="{{ 'Rp. ' . number_format((int)$datawo->grand_total,0,',','.') }}" name="grand_total" label="Grand Total"
                        placeholder="Grand Total" fgroup-class="col-md-6" readonly />

                    <x-adminlte-input value="{{ $datawo->email_to }}" name="email_to"
                        label="Email To" placeholder="Email To" fgroup-class="col-md-6" />

                    <x-adminlte-input value="{{ $datawo->invoice_number }}" name="invoice_number"
                        label="Invoice No" placeholder="Invoice No" fgroup-class="col-md-6" />

                    {{--
                    @php
                        $pilihan = [
                            'Invoice not created' => 'Invoice not created',
                            'Invoice created - wait approval' => 'Invoice created - wait approval',
                            'Invoice approved' => 'Invoice approved',
                            'Invoice approved - PO Already' => 'Invoice approved - PO Already',
                            'No Invoice - FOC' => 'No Invoice - FOC',
                            'No Invoice - Have PO already' => 'No Invoice - Have PO already',
                            'Invoice cancel' => 'Invoice cancel',
                        ];
                    @endphp
                    <x-adminlte-select2 value="{{ $datawo->invoice_status }}" label="INVOICE STATUS"
                        name="invoice_status" fgroup-class="col-md-6" placeholder="-Choose Invoice Status-">
                        <option value="">-Choose Invoice Status-</option>
                        @foreach ($pilihan as $tempat => $isi)
                            <option
                                @if (old('invoice_status') == $tempat) selected
                            @elseif ($datawo->invoice_status == $tempat)
                                selected @endif
                                value="{{ $tempat }}">{{ $isi }}</option>
                        @endforeach
                    </x-adminlte-select2>

                    <x-adminlte-input value="{{ $datawo->invoice_number }}" name="invoice_number" label="INVOICE NUMBER"
                        placeholder="Invoice Number" fgroup-class="col-md-6" />
                    --}}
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')
<script type="text/javascript" src="/vendors/select2/js/select2.js/"></script>
    <script type="text/javascript">		
		var rupiah1 = document.getElementById('rupiah1');
		rupiah1.addEventListener('keyup', function(e){ rupiah1.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});
		var rupiah2 = document.getElementById('rupiah2');
		rupiah2.addEventListener('keyup', function(e){ rupiah2.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});
		var rupiah3 = document.getElementById('rupiah3');
		rupiah3.addEventListener('keyup', function(e){ rupiah3.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});
		var rupiah5 = document.getElementById('rupiah5');
		rupiah5.addEventListener('keyup', function(e){ rupiah5.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});
		var rupiah6 = document.getElementById('rupiah6');
		rupiah6.addEventListener('keyup', function(e){ rupiah6.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});
		var rupiah9 = document.getElementById('rupiah9');
		rupiah9.addEventListener('keyup', function(e){ rupiah9.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});
		var rupiah10 = document.getElementById('rupiah10');
		rupiah10.addEventListener('keyup', function(e){ rupiah10.value = formatRupiah(this.value, 'Rp. '); calculateTotal();});

		/* Fungsi formatRupiah */
		function formatRupiah(angka, prefix){
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split   		= number_string.split(','),
			sisa     		= split[0].length % 3,
			rupiah     		= split[0].substr(0, sisa),
			ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);
            //console.log(number_string);
			// tambahkan titik jika yang di input sudah menjadi angka ribuan
			if(ribuan){
				separator = sisa ? '.' : '';
				rupiah += separator + ribuan.join('.');
			}
            //console.log(rupiah);
			rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
			return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
		}

        function calculateTotal()
        {           
            //rupiah4 = rupiah1 + rupiah2 + rupiah3 
            var rupiah4 = document.getElementById('rupiah4');
            var rupiah7 = document.getElementById('rupiah7');
            var rupiah8 = document.getElementById('rupiah8');

            var rupiah1plain = rupiah1.value.replaceAll('.','').replace('Rp ', '');
            rupiah1plain = rupiah1plain == '' ? 0 : rupiah1plain;
            var rupiah2plain = rupiah2.value.replaceAll('.','').replace('Rp ', '');
            rupiah2plain = rupiah2plain == '' ? 0 : rupiah2plain;
            var rupiah3plain = rupiah3.value.replaceAll('.','').replace('Rp ', '');
            rupiah3plain = rupiah3plain == '' ? 0 : rupiah3plain;
            var totalservice = parseInt(rupiah1plain) + parseInt(rupiah2plain) + parseInt(rupiah3plain);
            rupiah4.value = formatRupiah(totalservice.toString(), 'Rp. ');

            var rupiah5plain = rupiah5.value.replaceAll('.','').replace('Rp ', '');
            rupiah5plain = rupiah5plain == '' ? 0 : rupiah5plain;
            var rupiah6plain = rupiah6.value.replaceAll('.','').replace('Rp ', '');
            rupiah6plain = rupiah6plain == '' ? 0 : rupiah6plain;
            var rupiah9plain = rupiah9.value.replaceAll('.','').replace('Rp ', '');
            rupiah9plain = rupiah9plain == '' ? 0 : rupiah9plain;
            var rupiah10plain = rupiah10.value.replaceAll('.','').replace('Rp ', '');
            rupiah10plain = rupiah10plain == '' ? 0 : rupiah10plain;
            var totalparts = parseInt(rupiah5plain) + parseInt(rupiah6plain) + parseInt(rupiah9plain) + parseInt(rupiah10plain);
            rupiah7.value = formatRupiah(totalparts.toString(), 'Rp. ');

            var grandtotal = totalservice + totalparts;
            rupiah8.value = formatRupiah(grandtotal.toString(), 'Rp. ');
        }
	</script>
    <script>
        console.log('Hi!');
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });
           

            $('#wo_date').val('{!! $datawo->wo_date !!}');


        });
    </script> 
    <script type="text/javascript">
        $('.cari').select2({
            placeholder: 'Find Product...',
            ajax: {
                url: '/cariproduct',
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
                    url:"/getproductinformation",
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
        
        jQuery(document).delegate('a.wodateclicked', 'click', function(e) {
                e.preventDefault(); 
                $('#wo_date').val('');
            });
    </script>
@stop