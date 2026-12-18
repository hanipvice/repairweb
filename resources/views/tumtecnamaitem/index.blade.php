@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Tumtec Nama Item</h1>
@stop

@section('content')
    <div class="card">
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">
            <div class="table-toolbar" style="margin-bottom: 1rem;">
                @if (Auth::check() && Auth::user()->canModifyData())
                <div class="btn-group">
                    <a href="{{ route('tumtecnamaitem.create') }}" id="editable_table_new" class=" btn btn-default">
                        Add Data &nbsp <i class="fa fa-plus"></i>
                    </a>
                </div>
                @endif
                <div class="btn-group float-right">
                    <a href="{{ route('tumtecnamaitem.export') }}" id="editable_table_new" class=" btn btn-default">
                    Export &nbsp <i class="fa fa-save"></i>
                    </a>
                </div>
            </div>

            <table class="table table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Item</th>
                        <th>Dibuat di tanggal</th>
                        <th>Terakhir di update</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listtumtecnamaitem as $tumtecnamaitem)
                        <tr>
                            <td>{{ $tumtecnamaitem->id }}</td>
                            <td>{{ $tumtecnamaitem->nama_item }}</td>
                            <td>{{ $tumtecnamaitem->created_at }}</td>
                            <td>{{ $tumtecnamaitem->updated_at }}</td>
                            <td class="row">
                                @php($readOnly = Auth::check() && !Auth::user()->canModifyData())
                                <form action="{{ route('tumtecnamaitem.destroy', $tumtecnamaitem->id) }}" method="POST"
                                    class="mr-2">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-danger {{ $readOnly ? 'disabled' : '' }}" @if($readOnly) disabled style="pointer-events: none; opacity: 0.6;" @endif>
                                        <i class="fas fa-trash-alt "></i>
                                    </button>
                                </form>
                                <a class="btn btn-warning {{ $readOnly ? 'disabled' : '' }}" @if($readOnly) style="pointer-events: none; opacity: 0.6;" @endif href="{{ route('tumtecnamaitem.edit', $tumtecnamaitem->id) }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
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
@stop

@section('js')
   <!--Plugin scripts-->
   <script type="text/javascript" src="{{ asset('vendors/select2/js/select2.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/jquery.dataTables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.responsive.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.buttons.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('/vendors/datatables/js/buttons.colVis.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.print.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/buttons.html5.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/sweetalert/js/sweetalert2.min.js') }}"></script>
    <!--End of plugin scripts-->

    <script>
        console.log('Hi!');
    </script>

    <script type="text/javascript" >
        
        $(document).ready(function() {
            var table = $('#editable_table');
            var t = table.DataTable({
                dom: "<'text-right'B><f>lr<'table-responsive't><'row'<'col-md-5 col-12'i><'col-md-7 col-12'p>>",
                buttons: [
                    //hide copy, csv and print button
                ],
                "columnDefs": [ {
                    "searchable": false,
                    "orderable": false,
                    "targets": [0, 4]
                } ],
                "order": [[ 1, 'asc' ]]            
            });
        
            t.on('order.dt search.dt', function () {
            t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                    cell.innerHTML = i+1;
                    t.cell(cell).invalidate('dom');
                });
            }).draw();
        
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
