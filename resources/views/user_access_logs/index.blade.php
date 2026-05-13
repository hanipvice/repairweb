@extends('adminlte::page')

@section('title', 'User Access Log')

@section('content_header')
    <h1>User Access Log</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body table-responsive p-3">
            <table class="table table-striped table-bordered table-hover dataTable no-footer" id="log_table" role="grid" style="width: 100%;">
                <thead>
                    <tr role="row">
                        <th>Time</th>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>Action</th>
                        <th>Method</th>
                        <th>Path</th>
                        <th>User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    <tr> 
                        <td align="center" colspan="7" class="dataTables_empty">Loading data from server</td> 
                    </tr>                        
                </tbody>
            </table>   
        </div>      
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('vendors/datatables/css/dataTables.bootstrap4.min.css') }}"/>
@stop

@section('js')
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/jquery.dataTables.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendors/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#log_table').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "{{ route('user_access_logs.data') }}",
                    "type": "POST"
                },
                "columns": [
                    { "data": "created_at" },
                    { "data": "user_name" },
                    { "data": "ip_address" },
                    { "data": "action" },
                    { "data": "method" },
                    { "data": "path" },
                    { "data": "user_agent" }
                ],
                "order": [[ 0, 'desc' ]]
            });
        });
    </script>    
@stop
