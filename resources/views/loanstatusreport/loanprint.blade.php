<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Loan Status Print</title>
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
                                    <p style="margin: 0px; padding-bottom: 5px;line-height: 1.2rem;">Total Tools in Loan</p>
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
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:33.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">LoanID</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:70.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">MERK</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:80.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Brand</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:75.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Serial Number</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:117.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Kelengkapan</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:180.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Peminjam</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:70.3333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Tgl. Peminjaman</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:200.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">PIC Pengirim</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:200.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Tgl. Dikembalikan</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">PIC Penerima</th>
                                            <th class="sorting_disabled" rowspan="1" colspan="1" style="width:125.333px;padding:3px;vertical-align:middle;border-top:1px solid #dee2e6;white-space:normal;text-align:center;line-height:18px;border-bottom:2px solid #dee2e6;border:1px solid #dee2e6;border-bottom-width:2px;">Loan Status</th>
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
                                                <td style="min-width:70px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->MERK }}</td>
                                                <td style="min-width:80px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->Brand }}</td>
                                                <td style="min-width:75px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->serialnumber }}</td>
                                                <td style="min-width:100px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ str_replace('<br />', '', $record->kelengkapan) }}</td>
                                                <td style="min-width:180px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->peminjam }}</td>
                                                <td style="min-width:70px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->peminjam_date }}</td>
                                                <td style="min-width:200px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->pengirim }}</td>
                                                <td style="min-width:200px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->kembali_date }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6;">{{ $record->penerima }}</td>
                                                <td style="min-width:125px;white-space:normal;padding:3px;vertical-align:top;border-top:1px solid #dee2e6;border:1px solid #dee2e6; background-color:{{ $record->backcolor }}; color: {{ $record->color }};">{{ $record->crstatus }}</td>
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