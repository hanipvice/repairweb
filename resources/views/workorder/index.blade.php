@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Work Order</h1>
@stop

@section('content')
    @if (session('peringatan'))
        <div class="alert alert-warning" role="alert">{{ session('peringatan') }}</div>
    @endif

    @if (session('perhatian'))
        <div class="alert alert-warning" role="alert">
            Check the parts before printing the quotation:
            @foreach (session('perhatian') as $kalimat)
                <div>{{ $kalimat }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        {{--
        <div class="card-header" style="">
            <h3 class="card-title">Work Order Table</h3>

        </div>
        --}}
        <div id="overlay">
            <div class="cv-spinner">
                <span class="spinner"></span>
            </div>
        </div>
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">
            <div class="table-toolbar" style="margin-bottom: 1rem;">
                {{--
                <div class="btn-group">
                    <a href="{{ route('workorder.create') }}" id="editable_table_new" class=" btn btn-default">
                        Add Data &nbsp <i class="fa fa-plus"></i>
                    </a>
                </div>
                --}}
                <div class="btn-group">
                    <a href="{{ route('workorder.export') }}" id="editable_table_new" class=" btn btn-default">
                    Export &nbsp <i class="fa fa-save"></i>
                    </a>
                </div>
            </div>

            <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid">
            <thead>
                <tr role="row">
                    <th style="position:relative; z-index:10; left:0px; position: sticky; background-color:  white;"></th>
                    <th style="position:relative; z-index:10; left:40.5px; position: sticky; background-color:  white;">CBID</th>
                    <th>Mitra</th>
                    <th>WO Status</th>	
                    <th>WO No.</th>	
                    <th>WO Date</th>	
                    <th>Invoice No.</th>
                    <th>Payment Status</th>	
                    <th>Prepared By</th>	
                    <th>Company Address</th>	
                    <th>Shipment Address If Different</th>	
                    <th>Approval PIC Name</th>	
                    <th>Approval PIC Email</th>	
                    <th>Approval PIC Mobile</th>	
                    <th>Service Price</th>	
                    <th>Domestic Shipment Price</th>	
                    <th>Domestic Shipment Description</th>	
                    <th>Foreign Shipment Price</th>	
                    <th>Foreign Shipment Description</th>	
                    <th>Total Service</th>	
                    <th>Part 1 Name</th>	
                    <th>Part 1 Price</th>	
                    <th>Part 2 Name</th>	
                    <th>Part 2 Price</th>	
                    <th>Part 3 Name</th>	
                    <th>Part 3 Price</th>	
                    <th>Part 4 Name</th>	
                    <th>Part 4 Price</th>	
                    <th>Total Parts</th>	
                    <th>Grand Total</th>	
                    <th>Email To</th>	
                    {{--
                    <th>Invoice Status</th>
                    <th>Invoice Number</th>
                    --}}
                    @if  ( (Auth::user()->email) =='faudrial.aryan@telemedia.id') 
                    <th>Action</th>   
                    @endif  
                    <th>Repair WO</th>                                                                                         
                    <th>Email</th>                                                                                         
                </tr>
                </thead>
                <tbody>
                <tr> 
                        <td align="center" colspan="16" class="dataTables_empty">Loading data from server</td> 
                </tr>                        

                </tbody>
            </table>   

        </div>      
        <!-- /.card-body -->
    </div>
    <!-- /.card-footer -->
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/select2/css/select2.min.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/datatables/css/dataTables.bootstrap4.min.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/pages/dataTables.bootstrap.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/pages/tables.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/sweetalert/css/sweetalert2.min.css') }}"/>

    <style>
        /*
        th, td { white-space: nowrap; }
        div.dataTables_wrapper {
            width: 800px;
            margin: 0 auto;
        }
        */
        #overlay{	
            position: fixed;
            top: 0;
            z-index: 100;
            width: 100%;
            height:100%;
            display: none;
            background: rgba(0,0,0,0.6);
            }
            .cv-spinner {
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;  
            }
            .spinner {
            width: 40px;
            height: 40px;
            border: 4px #ddd solid;
            border-top: 4px #2e93e6 solid;
            border-radius: 50%;
            animation: sp-anime 0.8s infinite linear;
            }
            @keyframes sp-anime {
            100% { 
                transform: rotate(360deg); 
            }
            }
            .is-hide{
            display:none;
            }        
    </style>
@stop

@section('js')
    <!--Plugin scripts-->
    <script type="text/javascript" src="{{ asset('vendors/select2/js/select2.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/jquery.dataTables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.print.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/sweetalert/js/sweetalert2.min.js') }}"></script>
    <!--End of plugin scripts-->

    <script>
        console.log('Hi!');
    </script>
    <script type="text/javascript" >
      /* Formatting function for row details - modify as you need */
      function format ( d ) {
            // `d` is the original data object for the row
            return '' +
            '<div style="float: left; left:10px; position: sticky; z-index:10;">'+
                '<div style="float: left;">'+
                    '<b>Checkbook Information</b><br>'+
                    'Check In Date: <br>'+
                    'Received By: <br>'+
                    'Battery SN: <br>'+
                    'Adaptor: <br>'+
                    'Others: <br>'+
                    'Sales Account: <br>'+
                    'PIC Name: <br>'+
                    '...<br>'+
                '</div>'+
                '<div style="float: left; padding-left: 25px">'+                    
                    '<b>Product Information</b><br>'+
                    'Customer Name: '+d.customer_name+'<br>'+
                    'Brand: '+d.brand_name+'<br>'+
                    'Type: '+d.type_unit+'<br>'+
                    'Model: '+d.model+'<br>'+
                    'Unit SN: '+d.unit_sn+'<br>'+
                    'Warranty Expires Date: '+d.warranty_exp_date+'<br>'+
                    'Warranty Status: '+d.pwstatus+'<br>'+
                '</div>'+
            '</div>';
            
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });

            var email = ('{!! $email !!}');
            //console.log('email ' + email);
            if (email != 'faudrial.aryan@telemedia.id')
            {
                var col = [
                    {
                        "className":      'dt-control stickcol1',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": ''
                    },
                    { 
                        "className":      'stickcol2',
                        "data": "id" 
                    },
                    { "data": "mitra" },
                    { "data": "wstatus" },
                    { "data": "wo_no" },
                    { "data": "wo_date" },
                    { "data": "invoice_number" },
                    { "data": "payment_status" },
                    { "data": "prepared_by" },
                    { "data": "company_address" }, 
                    { "data": "shipment_address_if_different" },
                    { "data": "approve_pic_name" },
                    { "data": "approve_pic_email" },
                    { "data": "approve_pic_mobile" }, 
                    { "data": "service_price" }, 
                    { "data": "domestic_shipment_price" },
                    { "data": "domestic_shipment_description" },
                    { "data": "foreign_shipment_price" }, 
                    { "data": "foreign_shipment_description" }, 
                    { "data": "total_service" }, 
                    { "data": "part_1_name" },
                    { "data": "part_1_price" },
                    { "data": "part_2_name" },
                    { "data": "part_2_price" },
                    { "data": "part_3_name" },
                    { "data": "part_3_price" },
                    { "data": "part_4_name" },
                    { "data": "part_4_price" },
                    { "data": "total_parts" },
                    { "data": "grand_total" },
                    { "data": "email_to" },
                    //{ "data": "invoice_status" },  
                    //{ "data": "invoice_number" },
                    //{ 
                    //    "data": "Action", 
                    //    "name": "Action",
                    //    "searchable": false,
                    //    "orderable":false,
                    //    render:function (data, type, full, meta) {
                    //        return full['Action'];                        
                    //    }
                    //},    
                    { "data": "Export", 
                        "name": "Export",
                        "searchable": false,
                        "orderable":false,
                        render:function (data, type, full, meta) {
                            return full['Export'];                        
                        }
                    },    
                    { "data": "SendEmail", 
                        "name": "SendEmail",
                        "searchable": false,
                        "orderable":false,
                        render:function (data, type, full, meta) {
                            return full['SendEmail'];                        
                        }
                    }     
                ];            
            }
            else
            {
                var col = [
                    {
                        "className":      'dt-control stickcol1',
                        "orderable":      false,
                        "data":           null,
                        "defaultContent": ''
                    },
                    { 
                        "className":      'stickcol2',
                        "data": "id" 
                    },
                    { "data": "mitra" },
                    { "data": "wstatus" },
                    { "data": "wo_no" },
                    { "data": "wo_date" },
                    { "data": "invoice_number" },
                    { "data": "payment_status" },
                    { "data": "prepared_by" },
                    { "data": "company_address" }, 
                    { "data": "shipment_address_if_different" },
                    { "data": "approve_pic_name" },
                    { "data": "approve_pic_email" },
                    { "data": "approve_pic_mobile" }, 
                    { "data": "service_price" }, 
                    { "data": "domestic_shipment_price" },
                    { "data": "domestic_shipment_description" },
                    { "data": "foreign_shipment_price" }, 
                    { "data": "foreign_shipment_description" }, 
                    { "data": "total_service" }, 
                    { "data": "part_1_name" },
                    { "data": "part_1_price" },
                    { "data": "part_2_name" },
                    { "data": "part_2_price" },
                    { "data": "part_3_name" },
                    { "data": "part_3_price" },
                    { "data": "part_4_name" },
                    { "data": "part_4_price" },
                    { "data": "total_parts" },
                    { "data": "grand_total" },
                    { "data": "email_to" },
                    //{ "data": "invoice_status" },  
                    //{ "data": "invoice_number" },
                    { 
                        "data": "Action", 
                        "name": "Action",
                        "searchable": false,
                        "orderable":false,
                        render:function (data, type, full, meta) {
                            return full['Action'];                        
                        }
                    },    
                    { "data": "Export", 
                        "name": "Export",
                        "searchable": false,
                        "orderable":false,
                        render:function (data, type, full, meta) {
                            return full['Export'];                        
                        }
                    },    
                    { "data": "SendEmail", 
                        "name": "SendEmail",
                        "searchable": false,
                        "orderable":false,
                        render:function (data, type, full, meta) {
                            return full['SendEmail'];                        
                        }
                    }     
                ]; 
            }

            var table = $('#editable_table');
            var t = table.DataTable({
                dom: "<'text-right'B><f>lr<'table-responsive't><'row'<'col-md-5 col-12'i><'col-md-7 col-12'p>>",
                buttons: [
                   //hide copy, csv and print button 
                ],
                scrollY:        "350px",
                scrollX:        true,
                scrollCollapse: true,
                "lengthMenu": [ 15, 25, 50, 100 ],
                "pageLength":25, 
                "processing": true,
                "serverSide": true,
                "ajax": {
                "url": "{{route('workorderlist')}}",
                "type": "POST",
                "data": function(d) {
                    //console.log('yahooo');
                },
                "dataType": "json"
                },
                "columns": col,           
                "columnDefs": [ {
                    "searchable": true,
                    "orderable": true,
                    "targets": 0
                    }        
                ],
                "order": [[ 1, 'desc' ]]
              
            });
      
            /*
            t.on('order.dt search.dt', function () {
            t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                    cell.innerHTML = i+1;
                    t.cell(cell).invalidate('dom');
            });
            }).draw();
            */

            $('select').select2({
                minimumResultsForSearch: -1
            });

            var tableWrapper = $("#editable_table_wrapper");
            tableWrapper.find(".dataTables_length select").select2({
                minimumResultsForSearch: -1 //hide search box with special css class
            }); // initialize select2 dropdown
            $("#editable_table_wrapper .dt-buttons .btn").addClass('btn-light').removeClass('btn-default');
            $(".dataTables_wrapper").removeClass("form-inline");
            $(".dataTables_paginate .pagination").addClass("float-right");
        
            var tableColumnToggler = $('#editable_table_column_toggler');

            /* handle show/hide columns*/
            $('input[type="checkbox"]', tableColumnToggler).on("change",function() {
                /* Get the DataTables object again - this is not a recreation, just a get of the object */
                
                // Get the column API object
                var column = t.column( $(this).attr('data-column') );
        
                // Toggle the visibility
                column.visible( ! column.visible() );
                    
                
                //var iCol = parseInt($(this).attr("data-column"));
                // var bVis = oTable.fnSettings().aoColumns[iCol].bVisible;
                // oTable.fnSetColumnVis(iCol, (bVis ? false : true));
                return false;
            });
            
            // Add event listener for opening and closing details
            $('#editable_table tbody').on('click', 'td.dt-control', function () {
                var tr = $(this).closest('tr');
                var row = t.row( tr );
                //console.log((row.data()).allproduct_id);
                if ( row.child.isShown() ) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('dt-hasChild shown');
                }
                else {
                    // Open this row
                    var data = row.data();                    
                    if (data.id > 0)            
                    {
                        $.ajax({
                            type: "POST",
                            url:"getproductinformationdetail",
                            data:{
                                id:data.allproduct_id,
                                type_id:data.type_id
                            },
                            dataType: "json",
                            success: function (response) {
                                
                                //console.log(row.data());
                                var fullinfo = '<div style="float: left; left:10px; position: sticky; z-index:10;">'+
                                    '<div style="float: left;">'+
                                        '<b>Checkbook Information</b><br>'+
                                        'Check In Date: '+data.check_in_date+'<br>'+
                                        'Received By: '+data.pstaff_name+'<br>'+
                                        'Warranty Status '+data.pwstatus+'<br>'+
                                        'Additional Battery SN: '+data.battery_sn+'<br>'+
                                        'Additional Adaptor: '+data.adaptors+'<br>'+
                                        'Others: '+data.others+'<br>'+
                                        'Sales Account: '+data.cbstaff_name+'<br>'+
                                        'PIC Name: '+data.pic_name+'<br>'+
                                        'PIC Mobile No: '+data.pic_no+'<br>'+
                                        'Problem Description: '+data.problem_desc+' <br>'+
                                        'Action Plan: '+data.action_plan+'<br>'+
                                        'Repair Category: '+data.category+'<br>'+
                                        'Target Date of Completion: '+data.target_date_completion+' <br>'+
                                        'Progress Remark: '+data.proggress_remark+'<br>'+
                                        'Check Out Date: '+data.check_out_date+'<br>'+
                                        'Repair Status: '+data.crstatus+'<br>'+
                                        //'Payment Status: '+data.payment_status+'<br>'+
                                    '</div>'+
                                    '<div style="float: left; padding-left: 25px">'+
                                        response+
                                    '</div>'+
                                '</div>';
                                //console.log(fullinfo);
                                row.child( fullinfo ).show();
                            }
                        });
                        //row.child( format(row.data()) ).show();
                        tr.addClass('dt-hasChild shown');
                    }
                }
            } );


            jQuery(function($){
                //$(document).ajaxSend(function() {
                    //$("#overlay").fadeIn(300);　
                //});
                    

                jQuery(document).delegate('a.sendemailclicked', 'click', function(e) {
                    e.preventDefault(); 
                    var textchanged = jQuery(this).text();
                    var idcheckbook = jQuery(this).attr('data-idcheckbook');
                    //console.log(textchanged + idcheckbook);
                    var emails = $(this).closest("tr").find('td:eq(30)').text();
                    console.log(emails);
                    
                    swal({
                        title: "Apakah anda yakin?",
                        text: "Data akan diemail!",
                        type: "warning",
                        confirmButtonText: "Kirim",
                        cancelButtonText: "Batal",
                        showCancelButton: true, 
                        })
                        .then((willDelete) => {
                            if (willDelete) {
                                $("#overlay").fadeIn(300);　
                                $.ajax({
                                    type: "POST",
                                    url:"sendemail",
                                    data:{
                                        emails:emails,
                                        idcheckbook:idcheckbook
                                    },
                                    dataType: "json",
                                    success: function (response) {
                                        //alert("Berhasil");
                                        $('#sendemail'+idcheckbook).text(' Send ('+response+')');
                                        swal("Email Succesfully Sent!", "", "success");
                                    }
                                }).done(function() {
                                    setTimeout(function(){
                                    $("#overlay").fadeOut(300);
                                },500);
                                });




                                
                            } else {
                                swal("Data anda aman!", "error");
                            }
                    }).catch(swal.noop);                    
                });



            });


           
        });
         
    </script>    
@stop
