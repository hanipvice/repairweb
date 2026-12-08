@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Product</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">
            <div class="table-toolbar" style="margin-bottom: 1rem;">
                @if (Auth::check() && Auth::user()->canModifyData())
                <div class="btn-group">
                    <a href="{{ route('product13.create') }}" id="editable_table_new" class=" btn btn-default">
                        Add Data &nbsp <i class="fa fa-plus"></i>
                    </a>
                </div>
                @endif
                <div class="btn-group float-right">
                    <a href="{{ route('exportproduct13') }}" id="editable_table_new" class=" btn btn-default">
                    Export &nbsp <i class="fa fa-save"></i>
                    </a>
                </div>
            </div>
            <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid">
            <thead>
                <tr role="row">
                    <th>ID</th>
                    <th>Incoming Date</th>
                    <th>MERK</th>
                    <th>NAMA ITEM</th>
                    <th>Module</th> 
                    <th>Serial Number</th>
                    <th>Adapter</th> 
                    <th>Battery</th> 
                    <th>Module TEM</th> 
                    <th>Antena GPS TAOGLAS</th> 
                    <th>QR Code</th>                    
                    <th>PID</th>
                    <th>Delivery Date</th>
                    <th>Warranty Date</th>
                    <th>MITRA</th>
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
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/select2/css/select2.min.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/datatables/css/dataTables.bootstrap4.min.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/pages/dataTables.bootstrap.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('css/pages/tables.css') }}"/>
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/sweetalert/css/sweetalert2.min.css') }}"/>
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
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });

            var col = [
                { "data": "id" },
                { "data": "data1" },
                { "data": "data2" },
                { "data": "data3" },
                { "data": "data4" },
                { "data": "data5" },
                { "data": "data6" },
                { "data": "data7" },
                { "data": "data8" },
                { "data": "data9" },
                { "data": "data10" },
                { "data": "data11" },
                { "data": "data12" },
                { "data": "data13" },
                { "data": "data14" },
                { "data": "Action", 
                    "className": 'rowaction',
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
                scrollY:        "350px",
                scrollX:        true,
                scrollCollapse: true, 
               "lengthMenu": [ 15, 25, 50, 100 ],
                "pageLength":25, 	   
                "processing": true,
                "serverSide": true,
                "ajax": {
                "url": "{{route('product13list')}}",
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
                "order": [[ 0, 'desc' ]]
              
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
