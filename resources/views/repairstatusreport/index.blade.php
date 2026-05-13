@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Repair Status Report</h1>
@stop

@section('content')
    <div class="card">
        <div id="overlay">
            <div class="cv-spinner">
                <span class="spinner"></span>
            </div>
        </div>
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">

            @if  ( (Auth::user()->email) =='anita.putri@telemedia.id' || (Auth::user()->email) =='moektie@gmail.com' || (Auth::user()->email) =='faudrial.aryan@telemedia.id' || (Auth::user()->email) =='bagas@telemedia.id' || (Auth::user()->email) =='andy.gustian@telemedia.id' || (Auth::user()->email) == 'rizky.maulana@telemedia.id')
            <div class="row col-md-12" style="background-color: #cce4ec; border-radius: .25rem; padding: 7.5px; margin-bottom: 1rem;">
                <div class="form-group col-md-6" style="margin-bottom: 0px">
                    <div class="form-group col-md-12" style="margin-bottom: 0.5rem;">
                        <label style="margin-bottom: 0;">To:</label>
                        <textarea id="toemail" rows="3" name="toemail" required style="resize: none;" class="form-control" rows="1" placeholder="To:">hendrik.riantono@telemedia.id, ferry.susanto@telemedia.id, micki.busroni@telemedia.id, rezza.kurnia@telemedia.id, delicia.jeanyka@telemedia.id, katharina@telemedia.id, faudrial.aryan@telemedia.id, anita.putri@telemedia.id, nancy.yahya@telemedia.id, leni@telemedia.id, maulana@telemedia.id</textarea>
                    </div>
                    <div class="col-md-12">
                        <label style="margin-bottom: 0px;">Subject:</label>
                        <textarea id="subjectemail" rows="2" name="subjectemail" required style="resize: none;" class="form-control" rows="1" placeholder="Subject:">Repair Status Report</textarea>
                    </div>   
                    <div class="col-md-12" style="margin-top: 7px;">
                        <i><b>Attention</b>: To and Cc emails are separated by commas</i>
                    </div>                    
                </div>
                <div class="form-group col-md-6" style="margin-bottom: 0px">
                    <div class="col-md-12" style="margin-bottom: 0.5rem;">
                        <label style="margin-bottom: 0px;">Cc:</label>
                        <textarea id="ccemail" rows="3" name="ccemail" required style="resize: none;" class="form-control" rows="1" placeholder="Cc:">instrument.support@telemedia.id, win.mahendra@telemedia.id</textarea>
                    </div>                  
                    <div class="col-md-12">
                        <label style="margin-bottom: 0px;">Body:</label>
                        <textarea id="bodyemail" rows="2" name="bodyemail" required style="resize: none;" class="form-control" rows="1" placeholder="Body:">Please find the latest of Repair Status</textarea>
                    </div> 
                    <div class="form-group col-md-12" style="margin-bottom: 0.5rem;">
                        <div class="btn-group" style="float: right; padding-top: 5px;">
                            <a href="#" id="editable_table_new" class="sendemailclicked btn btn-default">
                            Kirim Email &nbsp <i class="fa fa-paper-plane"></i>
                            </a>
                        </div>                       
                    </div>
                </div>
            </div>        
            @endif


            <div class="row">
                <div class="col-lg-2 col-6">
                    <div class="small-box bg-info" style="text-align: center;">
                        <div class="inner" style="padding: 0px;">
                            <h3 style="margin-bottom: 0px;">{{ $totalRecords }}</h3>
                            <p style="padding-bottom: 5px;line-height: 1.2rem;">Total Tools in Workshop</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                    </div>
                </div>
            </div>

            <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid">
            <thead>
                <tr role="row">    
                    <th>CBID</th>
                    <th>Type</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Unit S/N</th>
                    <th>Mitra</th>
                    <th>Sales ACC</th>
                    <th>Problem Description</th>
                    <th>Action Plan</th>
                    <th>Target Date of Completion</th>
                    <th>Repair Status</th>
                    <th>WO Status</th>
                    <th>WO No</th>
                    <th>WO Date</th>
                    <th>INV No.</th>
                    <th>Payment Status</th>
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
       
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
            });

            var col = [
                { "data": "id" },
                { "data": "type_unit" },
                { "data": "brand_name" },
                { "data": "model" },
                { "data": "unit_sn" },
                { "data": "mitra" },
                { "data": "cbstaff_name" },
                { "data": "problem_desc" },
                { "data": "action_plan" },
                { "data": "target_date_completion" },
                { "data": "crstatus", 
                    "name": "RepairStatus",
                    "searchable": true,
                    "orderable":true,
                    render:function (data, type, full, meta) {
                        return full['RepairStatus'];                        
                    }
                },      
                { "data": "wstatus" },
                { "data": "wo_no" },
                { "data": "wo_date" },
                { "data": "invoice_number" },
                { "data": "payment_status" },                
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
                paging: false,
                info: false,
                "processing": true,
                "serverSide": true,
                searching: false,
                "ajax": {
                "url": "{{route('repairstatusreportlist')}}",
                "type": "POST",
                "data": function(d) {
                    //console.log('yahooo');
                },
                "dataType": "json"
                },
                "columns": col,           
                "columnDefs": [ {
                    "searchable": false,
                    "orderable": true,
                    "targets": 0
                    }        
                ],
                "order": [[ 0, 'asc' ]],
                "rowCallback": function( row, data ) {
                        //console.log(data.backcolor); 
                        $('td:eq(10)', row).css('background-color', data.backcolor);
                        $('td:eq(10)', row).css('color', data.color);
                    }
                
              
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
        


            jQuery(function($){
                $(document).ajaxSend(function() {
                    $("#overlay").fadeIn(300);　
                });
                    

                jQuery(document).delegate('a.sendemailclicked', 'click', function(e) {
                    e.preventDefault(); 
                    var toemail = $('textarea#toemail').val();
                    var ccemail = $('textarea#ccemail').val();
                    var subjectemail = $('textarea#subjectemail').val();
                    var bodyemail = $('textarea#bodyemail').val();
                    //console.log(ccemail);
                    // for sample. delete when live
                    //toemail = 'moektie@gmail.com, moektie2003@yahoo.com';
                    //ccemail = 'abdul.wahab@telemedia.id';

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
                                $.ajax({
                                    type: "POST",
                                    url:"sendrepairstatusemail",
                                    data:{
                                        toemail:toemail,
                                        ccemail:ccemail,
                                        subjectemail:subjectemail,
                                        bodyemail:bodyemail
                                    },
                                    dataType: "json",
                                    success: function (response) {
                                        swal("Email Succesfully Sent!", "", "success");
                                        //console.log(response);
                                        //alert("Berhasil");
                                        //$('#sendemail'+idcheckbook).text(' Send ('+response+')');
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
