@extends('adminlte::page')

@section('title', 'List Checkbook')

@section('content_header')
    <h1>Checkbook</h1>
@stop

@section('content')
    <div class="card">
        {{--
        <div class="card-header" style="">
            <h3 class="card-title">Checkbook Table</h3>

        </div>
        --}}
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">
            <div class="table-toolbar" style="margin-bottom: 1rem;">
                <div class="btn-group">
                    <a href="{{ route('checkbook.create') }}" id="editable_table_new" class=" btn btn-default">
                        Add Data &nbsp <i class="fa fa-plus"></i>
                    </a>
                </div>
                <div class="btn-group float-right">
                    <a href="{{ route('checkbook.export') }}" id="editable_table_new" class=" btn btn-default">
                    Export &nbsp <i class="fa fa-save"></i>
                    </a>

                    {{--
                    &nbsp;&nbsp;
                    <a class="btn btn-default" href="#" data-toggle="dropdown">
                        Columns
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <div style="width: 100px; height: 200px; overflow-y: scroll;" id="editable_table_column_toggler" class="dropdown-menu dropdown-checkboxes dropdown_checkbox_margin_left float-right">
                        <label><input type="checkbox" checked data-column="0">CBID</label>
                        <label><input type="checkbox" checked data-column="1">Check In Date</label>
                        <label><input type="checkbox" checked data-column="2">Received By</label>
                        <label><input type="checkbox" checked data-column="3">Brand</label>
                        <label><input type="checkbox" checked data-column="4">Type</label>
                        <label><input type="checkbox" checked data-column="5">Model</label>
                        <label><input type="checkbox" checked data-column="6">Unit SN</label>
                        <label><input type="checkbox" checked data-column="7">Warranty Expired Date</label>
                        <label><input type="checkbox" checked data-column="8">Warranty Status</label>
                        <label><input type="checkbox" checked data-column="9">Battery SN</label>
                        <label><input type="checkbox" checked data-column="10">Adaptor</label>
                        <label><input type="checkbox" checked data-column="11">Others</label>
                        <label><input type="checkbox" checked data-column="12">Sales ACC</label>
                        <label><input type="checkbox" checked data-column="13">Customer Name</label>
                        <label><input type="checkbox" checked data-column="14">PIC Name</label>
                        <label><input type="checkbox" checked data-column="15">PIC Mobile No</label>
                        <label><input type="checkbox" checked data-column="16">Problem Description</label>
                        <label><input type="checkbox" checked data-column="17">Action Plan</label>
                        <label><input type="checkbox" checked data-column="18">Repair Category</label>
                        <label><input type="checkbox" checked data-column="19">Target Date of Completion</label>
                        <label><input type="checkbox" checked data-column="20">Date of Departure to Principal</label>
                        <label><input type="checkbox" checked data-column="21">Date of Arrival from Principal</label>
                        <label><input type="checkbox" checked data-column="22">Progress Remark</label>
                        <label><input type="checkbox" checked data-column="23">Actual Date of Completion</label>
                        <label><input type="checkbox" checked data-column="24">Check Out Date</label>
                        <label><input type="checkbox" checked data-column="25">Repair Status</label>
                        <label><input type="checkbox" checked data-column="26">Payment Status</label>
                        <label><input type="checkbox" checked data-column="27">WO Status</label>
                        <label><input type="checkbox" checked data-column="28">Action</label>
                        <label><input type="checkbox" checked data-column="29">Export PDF</label> 
                    </div>
                    --}}
                </div>
                <div class="btn-group show-hide  float-right">
                    
                </div>
            </div>

            <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid">
            <thead>
                <tr role="row">
                    <th style="position:relative; z-index:10; left:0px; position: sticky; background-color:  white;"></th>
                    <th style="position:relative; z-index:10; left:40.5px; position: sticky; background-color:  white;">CBID</th>
                    <th>Check In Date</th>
                    <th>Mitra</th>
                    <th>Serial Number</th>
                    <th>Received By</th>
                    <th>Warranty Status</th>
                    {{--
                    <th>Additional Battery SN</th>
                    <th>Additional Adaptor</th>
                    --}}
                    <th>Others</th>
                    <th>Sales ACC</th>
                    <th>PIC Name</th>
                    <th>PIC Mobile No</th>
                    <th>Problem Description</th>
                    <th>Action Plan</th>
                    <th>Arc Count Splicer</th>
                    <th>Repair Category</th>
                    <th>Target Date of Completion</th>
                    <th>Date of Departure to Principal</th>
                    <th>Date of Arrival from Principal</th>
                    <th>Progress Remark</th>
                    <th>Actual Date of Completion</th>
                    <th>Check Out Date</th>
                    <th>WO Approved Date</th>
                    <th>Repair Status</th>
                    <th>Payment Status</th>
                    <th style="text:no-wrap;">WO Status</th>
                    <th>Action</th>
                    <th>Repair Service</th>                                              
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
<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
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
        function conformdelete(formid){
            var idform = 'formdelete'+formid;
            //alert('form'+formid);
            swal({
                title: "Apakah anda yakin?",
                text: "Data akan dirubah!",
                type: "warning",
                confirmButtonText: "Perbaharui",
                cancelButtonText: "Batal",
                showCancelButton: true, 
                })
                .then((willDelete) => {
                if (willDelete) {
                    document.getElementById(idform).submit();
                    //swal("Data telah sukses di hapus!", {
                    //    type: "success",
                    //});
                } else {
                    swal("Data anda aman!", "error");
                }
            }).catch(swal.noop);
        }
       /* Formatting function for row details - modify as you need */
        function format ( d ) {
            // `d` is the original data object for the row
            return '<b style="left:10px; position: sticky;">Product Information</b><br>'+
            '<l style="left:10px; position: sticky;">Customer Name: '+d.customer_name+'</l><br>'+
            '<l style="left:10px; position: sticky;">Brand: '+d.brand_name+'</l><br>'+
            '<l style="left:10px; position: sticky;">Type: '+d.type_unit+'</l><br>'+
            '<l style="left:10px; position: sticky;">Model: '+d.model+'</l><br>'+
            '<l style="left:10px; position: sticky;">Unit SN: '+d.unit_sn+'</l><br>'+
            '<l style="left:10px; position: sticky;">Warranty Expires Date: '+d.warranty_exp_date+'</l><br>'+
            '<l style="left:10px; position: sticky;">Warranty Status: '+d.pwstatus+'</l><br>';

            /*            
            return '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
                '<tr>'+
                    '<td>Full name:</td>'+
                    '<td>'+d.cbstaff_name+'</td>'+
                '</tr>'+
                '<tr>'+
                    '<td>Extension number:</td>'+
                    '<td>'+d.customer_name+'</td>'+
                '</tr>'+
                '<tr>'+
                    '<td>Extra info:</td>'+
                    '<td>And any further details here (images etc)...</td>'+
                '</tr>'+
            '</table>';
            */
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });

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
                { "data": "check_in_date" },
                { "data": "mitra" },
                { "data": "serialnumber" },
                { "data": "pstaff_name" },
                { "data": "wsstatus", 
                    "name": "WSStatus",
                    "searchable": true,
                    "orderable":true,
                    render:function (data, type, full, meta) {
                        return full['WSStatus'];                        
                    }
                }, 
                //{ "data": "battery_sn" },
                //{ "data": "adaptors" },
                { "data": "others" },
                { "data": "cbstaff_name" },
                { "data": "pic_name" },
                { "data": "pic_no" },
                { "data": "problem_desc" },
                { "data": "action_plan" },
                { "data": "arccountsplicer" },
                { "data": "category" },
                { "data": "target_date_completion" },
                { "data": "date_departure" },
                { "data": "date_arrival" },
                { "data": "proggress_remark" },
                { "data": "actual_date_completion" },
                { "data": "check_out_date" },
                { "data": "work_order_approved_date" },
                { "data": "crstatus", 
                    "name": "Repairstatus",
                    "searchable": true,
                    "orderable":true,
                    render:function (data, type, full, meta) {
                        return full['Repairstatus'];                        
                    }
                },      
                { "data": "payment_status" },             
                { "data": "wstatus", 
                    "name": "WOStatus",
                    "searchable": true,
                    "orderable":true,
                    render:function (data, type, full, meta) {
                        return full['WOStatus'];                        
                    }
                },    
                { 
                    "className": 'rowaction',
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
                }
            ];            
   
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
                    "url": "{{route('checkbooklist')}}",
                    "type": "POST",
                    "data": function(d) {
                    //console.log('yahooo');
                        //d._token = $("input[name=_token]").val();
                        //"_token"= "{{ csrf_token() }}";
                        //"id"= id;
                    },
                    "dataType": "json"
                },
                "columns": col,           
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
                    var id = (row.data()).allproduct_id;
                    var type_id = (row.data()).type_id;
                    //console.log(type_id);                    
                    if (id > 0)            
                    {
                        $.ajax({
                            type: "POST",
                            url:"getproductinformationdetail",
                            data:{
                                id:id,
                                type_id:type_id
                            },
                            dataType: "json",
                            success: function (response) {
                                //console.log(response);
                                row.child( response ).show();
                            }
                        });
                        //row.child( format(row.data()) ).show();
                        tr.addClass('dt-hasChild shown');
                    }
                }
            } );
            
            jQuery(document).delegate('a.repairstatusclicked', 'click', function(e) {
                e.preventDefault(); 
                var textchanged = jQuery(this).text();
                var idstatus = jQuery(this).attr('data-idstatus');
                var idcheckbook = jQuery(this).attr('data-idcheckbook');
                var backcolor = jQuery(this).attr('data-backcolor');
                var color = jQuery(this).attr('data-color');
                
                swal({
                    title: "Apakah anda yakin?",
                    text: "Data akan dirubah!",
                    type: "warning",
                    confirmButtonText: "Perbaharui",
                    cancelButtonText: "Batal",
                    showCancelButton: true, 
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            var idstatusold = $('a.valuerepairstatusdropdown'+idcheckbook).attr('data-idstatus');
                            if (idstatusold != idstatus)
                            {
                                $.ajax({
                                    type: "POST",
                                    url:"updatecheckbookrepairstatus",
                                    data:{
                                        idstatus:idstatus,
                                        idcheckbook:idcheckbook
                                    },
                                    dataType: "json",
                                    success: function (response) {
                                        $('a.valuerepairstatusdropdown'+idcheckbook).text(textchanged);
                                        $('a.valuerepairstatusdropdown'+idcheckbook).attr('data-idstatus', idstatus);
                                        $('a.valuerepairstatusdropdown'+idcheckbook).attr('style', 'border: 1px solid #ccc; padding: 0.575rem 0.75rem; line-height: 1.5; background-color:'+backcolor+'; color: '+color+';');
                                        $('a.valuewostatusdropdown'+idcheckbook).attr('style', 'border: 1px solid #ccc; padding: 0.575rem 0.75rem; line-height: 1.5; background-color:'+backcolor+'; color: '+color+';');
                                    }
                                });
                            }
                        } else {
                            swal("Data anda aman!", "error");
                        }
                }).catch(swal.noop);
            });

            jQuery(document).delegate('a.wostatusclicked', 'click', function(e) {
                e.preventDefault(); 
                var textchanged = jQuery(this).text();
                var idstatus = jQuery(this).attr('data-idstatus');
                var idcheckbook = jQuery(this).attr('data-idcheckbook');
                
                swal({
                    title: "Apakah anda yakin?",
                    text: "Data akan dirubah!",
                    type: "warning",
                    confirmButtonText: "Perbaharui",
                    cancelButtonText: "Batal",
                    showCancelButton: true, 
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            var idstatusold = $('a.valuewostatusdropdown'+idcheckbook).attr('data-idstatus');
                            if (idstatusold != idstatus)
                            {
                                $.ajax({
                                    type: "POST",
                                    url:"updatecheckbookwostatus",
                                    data:{
                                        idstatus:idstatus,
                                        idcheckbook:idcheckbook
                                    },
                                    dataType: "json",
                                    success: function (response) {
                                        $('a.valuewostatusdropdown'+idcheckbook).text(textchanged);
                                        $('a.valuewostatusdropdown'+idcheckbook).attr('data-idstatus', idstatus);
                                    }
                                });
                            }
                        } else {
                            swal("Data anda aman!", "error");
                        }
                }).catch(swal.noop);
            });

            jQuery(document).delegate('a.wsstatusclicked', 'click', function(e) {
                e.preventDefault(); 
                var textchanged = jQuery(this).text();
                var idstatus = jQuery(this).attr('data-idstatus');
                var idcheckbook = jQuery(this).attr('data-idcheckbook');
                var idstatusold = $('a.valuewsstatusdropdown'+idcheckbook).attr('data-idstatus');
                swal({
                    title: "Apakah anda yakin?",
                    text: "Data akan dirubah!",
                    type: "warning",
                    confirmButtonText: "Perbaharui",
                    cancelButtonText: "Batal",
                    showCancelButton: true, 
                    })
                    .then((willDelete) => {
                        if (willDelete) {
                            var idstatusold = $('a.valuewsstatusdropdown'+idcheckbook).attr('data-idstatus');
                            if (idstatusold != idstatus)
                            {
                                $.ajax({
                                    type: "POST",
                                    url:"updatecheckbookwsstatus",
                                    data:{
                                        idstatus:idstatus,
                                        idcheckbook:idcheckbook
                                    },
                                    dataType: "json",
                                    success: function (response) {
                                        $('a.valuewsstatusdropdown'+idcheckbook).text(textchanged);
                                        $('a.valuewsstatusdropdown'+idcheckbook).attr('data-idstatus', idstatus);
                                    }
                                });
                            }
                        } else {
                            swal("Data anda aman!", "error");
                        }
                }).catch(swal.noop);
            });
        });
         
    </script>    
@stop
