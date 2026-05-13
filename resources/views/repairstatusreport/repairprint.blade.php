<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Dashboard</title>
    </head>
    
    <body class="sidebar-mini" style="height: auto;">    
        <p>{{ $content }}</p>        
        <div class="wrapper">
            <div class="content-wrsapper ">
                <div class="content-header">
                    <div class="row">
                        <div class="col-lg-2 col-6" style="max-width: 120px;">
                            <div style="border-radius: .25rem; box-shadow: 0 0 1px rgba(0,0,0,.125),0 1px 3px rgba(0,0,0,.2); display: block; margin-bottom: 10px; position: relative; background-color: #17a2b8 !important; color: #fff !important; text-align: center;">
                                <div class="inner" style="padding: 0px;">
                                    <h3 style="margin: 0px; font-size: 2.2rem; font-weight: 700;">{{ $totalRecords }}</h3>
                                    <p style="margin: 0px; padding-bottom: 5px;line-height: 1.2rem;">Total Tools in Workshop</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-bag"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content">
                    <div class="container-fluid">
                        <div class="card">
                            <!-- /.card-header -->
                            <div class="table-responsive" style="display: block; width: 100%; overflow-x: auto;  -webkit-overflow-scrolling: touch;">
                                <table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid" style="width:100%;margin-bottom:1rem;color:#212529;background-color:transparent;border:0;border-collapse:separate !important;border-spacing:0;">
                                    <thead>
                                        <tr role="row">
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:33.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">CBID</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:70.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Type</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:80.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Brand</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:75.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Model</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:117.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Unit S/N</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:180.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Mitra</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:70.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Sales ACC</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:200.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Problem Description</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:200.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Action Plan</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Target Date of Completion</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Repair Status</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">WO Status</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:150.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">WO No</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">WO Date</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">INV No.</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Payment Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($records as $record)
                                            @if($loop->iteration % 2 == 0)
                                            <tr role="row" class="even">
                                            @else
                                            <tr role="row" class="odd" style="background-color: rgba(0, 0, 0, 0.05);">
                                            @endif
                                                <td style="white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->id }}</td>
                                                <td style="min-width:70px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->type_unit }}</td>
                                                <td style="min-width:80px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->brand_name }}</td>
                                                <td style="min-width:75px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->model }}</td>
                                                <td style="min-width:100px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->unit_sn }}</td>
                                                <td style="min-width:180px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->mitra }}</td>
                                                <td style="min-width:70px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->cbstaff_name }}</td>
                                                <td style="min-width:200px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->problem_desc }}</td>
                                                <td style="min-width:200px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->action_plan }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->target_date_completion }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6; background-color:{{ $record->backcolor }}; color: {{ $record->color }};">{{ $record->crstatus }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->wstatus }}</td>
                                                <td style="min-width:150px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->wo_no }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->wo_date }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->invoice_number }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->payment_status }}</td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-5 col-12"></div>
                                <div class="col-md-7 col-12"></div>
                            </div>
                        </div>      
                    </div>        
                </div>
            </div>
        </div>
        <p>Thanks</p>
    </body>
</html>