@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Product</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header" style="">
            <h3 class="card-title">Product Table</h3>

        </div>
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">
            <div class="table-toolbar" style="margin-bottom: 1rem;">
                @if (Auth::check() && Auth::user()->canModifyData())
                <div class="btn-group">
                    <a href="{{ route('product.create') }}" id="editable_table_new" class=" btn btn-default">
                        Add Data &nbsp <i class="fa fa-plus"></i>
                    </a>
                </div>
                @endif
                <div class="btn-group float-right">
                    <a href="{{ route('exportproduct') }}" id="editable_table_new" class=" btn btn-default">
                    Export &nbsp <i class="fa fa-save"></i>
                    </a>
                </div>
            </div>

            <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid">
            <thead>
                <tr role="row">
                    <th>ID</th>
                    <th>Customer Name</th>
                    <th>Brand</th>
                    <th>Type</th>
                    <th>Model</th>
                    <th>Serial Number</th>
                    <th>Warranty EXP Date</th>
                    <th>Warranty Status</th>
                    <th>Action</th>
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
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link type="text/css" rel="stylesheet" href="vendors/select2/css/select2.min.css"/>
    <link type="text/css" rel="stylesheet" href="/vendors/datatables/css/dataTables.bootstrap4.min.css"/>
    <link type="text/css" rel="stylesheet" href="/css/pages/dataTables.bootstrap.css"/>
    <link type="text/css" rel="stylesheet" href="/css/pages/tables.css"/>
@stop

@section('js')
   <!--Plugin scripts-->
   <script type="text/javascript" src="/vendors/select2/js/select2.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/jquery.dataTables.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/dataTables.bootstrap4.min.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/dataTables.responsive.min.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/dataTables.buttons.min.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/buttons.colVis.min.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/buttons.bootstrap.min.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/buttons.print.min.js/"></script>
    <script type="text/javascript" src="/vendors/datatables/js/buttons.html5.min.js/"></script>
    <script type="text/javascript" src="/vendors/sweetalert/js/sweetalert2.min.js/"></script>
    <!--End of plugin scripts-->

    <script>
        console.log('Hi!');
    </script>
    <script type="text/javascript" >
       
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });

            var col = [
                { "data": "id" },
                { "data": "customer_name" },
                { "data": "brand_name" },
                { "data": "type_unit" },
                { "data": "model_name" },
                { "data": "unit_sn" },
                { "data": "warranty_exp_date" },
                { "data": "pwstatus" },
                { "data": "Action", 
                    "name": "Action",
                    "searchable": false,
                    "orderable":false,
                    render:function (data, type, full, meta) {
                        return full['Action'];                        
                    }
                }   
            ];            
   
            var table = $('#editable_table');
            var t = table.DataTable({
                dom: "<'text-right'B><f>lr<'table-responsive't><'row'<'col-md-5 col-12'i><'col-md-7 col-12'p>>",
                buttons: [
                   //hide copy, csv and print button 
                ],
   
                "processing": true,
                "serverSide": true,
                "ajax": {
                "url": "{{route('productlist')}}",
                "type": "POST",
                "data": function(d) {
                    //console.log('yahooo');
                },
                "dataType": "json"
                },
                "columns": col,           
                "columnDefs": [ {
                    "searchable": false,
                    "orderable": false,
                    "targets": 0
                    }        
                ],
                "order": [[ 0, 'asc' ]]
              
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
        
        });
         
    </script>    
@stop
