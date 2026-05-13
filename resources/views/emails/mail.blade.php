<!DOCTYPE html>
<html>
<head>
    <title>Your WorkOrder</title>
</head>
<body>
<div class="content">
        <div class="container-fluid">
                <div class="card">
        
        <!-- /.card-header -->
        <div id="user_body" class="card-body table-responsive1 p-01">
            <div class="table-toolbar" style="margin-bottom: 1rem;">
                <div class="btn-group">
                    <a href="http://localhost:8079/checkbook/create" id="editable_table_new" class=" btn btn-default">
                        Add Data &nbsp; <i class="fa fa-plus"></i>
                    </a>
                </div>
                <div class="btn-group float-right">
                    <a href="http://localhost:8079/checkbook/export" id="editable_table_new" class=" btn btn-default">
                    Export &nbsp; <i class="fa fa-save"></i>
                    </a>

                    
                </div>
                <div class="btn-group show-hide  float-right">
                    
                </div>
            </div>

            <div id="editable_table_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"><div class="text-right"><div class="dt-buttons btn-group"></div></div><div><div id="editable_table_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control form-control-sm" placeholder="" aria-controls="editable_table"></label></div></div><div class="dataTables_length" id="editable_table_length"><label>Show <select name="editable_table_length" aria-controls="editable_table" class="custom-select custom-select-sm form-control form-control-sm select2-hidden-accessible" tabindex="-1" aria-hidden="true" data-select2-id="7"><option value="15">15</option><option value="25" data-select2-id="9">25</option><option value="50">50</option><option value="100">100</option></select><span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="8" style="width: 75px;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-editable_table_length-85-container"><span class="select2-selection__rendered" id="select2-editable_table_length-85-container" role="textbox" aria-readonly="true" title="25">25</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span> entries</label></div><div id="editable_table_processing" class="dataTables_processing card" style="display: none;">Processing...</div><div class="table-responsive"><div class="dataTables_scroll"><div class="dataTables_scrollHead" style="overflow: hidden; position: relative; border: 0px none; width: 100%;"><div class="dataTables_scrollHeadInner" style="box-sizing: content-box; width: 4823.3px; padding-right: 17px;"><table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" role="grid" style="margin-left: 0px; width: 4823.3px;"><thead>
                <tr role="row"><th style="z-index: 10; left: 0px; position: sticky; background-color: white; width: 16px;" class="dt-control stickcol1 sorting_disabled" rowspan="1" colspan="1" aria-label=""></th><th style="z-index: 10; left: 40.5px; position: sticky; background-color: white; width: 33.2833px;" class="stickcol2 sorting_desc" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" aria-sort="descending" aria-label="CBID: activate to sort column ascending">CBID</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 93.5333px;" aria-label="Check In Date: activate to sort column ascending">Check In Date</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 189.7px;" aria-label="Mitra: activate to sort column ascending">Mitra</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 82.1167px;" aria-label="Received By: activate to sort column ascending">Received By</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 126.167px;" aria-label="Warranty Status: activate to sort column ascending">Warranty Status</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 147.867px;" aria-label="Additional Battery SN: activate to sort column ascending">Additional Battery SN</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 129.817px;" aria-label="Additional Adaptor: activate to sort column ascending">Additional Adaptor</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 237.1px;" aria-label="Others: activate to sort column ascending">Others</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 66.1833px;" aria-label="Sales ACC: activate to sort column ascending">Sales ACC</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 73.4px;" aria-label="PIC Name: activate to sort column ascending">PIC Name</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 95.0833px;" aria-label="PIC Mobile No: activate to sort column ascending">PIC Mobile No</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 263.3px;" aria-label="Problem Description: activate to sort column ascending">Problem Description</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 264.1px;" aria-label="Action Plan: activate to sort column ascending">Action Plan</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 109.55px;" aria-label="Repair Category: activate to sort column ascending">Repair Category</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 179.033px;" aria-label="Target Date of Completion: activate to sort column ascending">Target Date of Completion</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 203.75px;" aria-label="Date of Departure to Principal: activate to sort column ascending">Date of Departure to Principal</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 198.067px;" aria-label="Date of Arrival from Principal: activate to sort column ascending">Date of Arrival from Principal</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 272.283px;" aria-label="Progress Remark: activate to sort column ascending">Progress Remark</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 178.967px;" aria-label="Actual Date of Completion: activate to sort column ascending">Actual Date of Completion</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 105.517px;" aria-label="Check Out Date: activate to sort column ascending">Check Out Date</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 223.767px;" aria-label="Repair Status: activate to sort column ascending">Repair Status</th><th class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 107.733px;" aria-label="Payment Status: activate to sort column ascending">Payment Status</th><th style="width: 176.483px;" class="sorting" tabindex="0" aria-controls="editable_table" rowspan="1" colspan="1" aria-label="WO Status: activate to sort column ascending">WO Status</th><th class="rowaction sorting_disabled" rowspan="1" colspan="1" style="width: 96.3333px;" aria-label="Action">Action</th><th class="sorting_disabled" rowspan="1" colspan="1" style="width: 98.1667px;" aria-label="Repair Service">Repair Service</th></tr>
                </thead></table></div></div><div class="dataTables_scrollBody" style="position: relative; overflow: auto; width: 100%; max-height: 350px;"><table class="table text-nowrap table-striped table-bordered table-hover dataTable no-footer" id="editable_table" role="grid" aria-describedby="editable_table_info" style="width: 4833px;"><thead>
                <tr role="row" style="height: 0px;"><th style="z-index: 10; left: 0px; position: sticky; background-color: white; width: 16px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" class="dt-control stickcol1 sorting_disabled" rowspan="1" colspan="1" aria-label=""><div class="dataTables_sizing" style="height: 0px; overflow: hidden;"></div></th><th style="z-index: 10; left: 40.5px; position: sticky; background-color: white; width: 33.2833px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" class="stickcol2 sorting_desc" aria-controls="editable_table" rowspan="1" colspan="1" aria-sort="descending" aria-label="CBID: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">CBID</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 93.5333px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Check In Date: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Check In Date</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 189.7px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Mitra: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Mitra</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 82.1167px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Received By: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Received By</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 126.167px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Warranty Status: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Warranty Status</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 147.867px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Additional Battery SN: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Additional Battery SN</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 129.817px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Additional Adaptor: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Additional Adaptor</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 237.1px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Others: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Others</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 66.1833px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Sales ACC: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Sales ACC</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 73.4px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="PIC Name: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">PIC Name</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 95.0833px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="PIC Mobile No: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">PIC Mobile No</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 263.3px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Problem Description: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Problem Description</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 264.1px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Action Plan: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Action Plan</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 109.55px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Repair Category: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Repair Category</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 179.033px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Target Date of Completion: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Target Date of Completion</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 203.75px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Date of Departure to Principal: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Date of Departure to Principal</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 198.067px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Date of Arrival from Principal: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Date of Arrival from Principal</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 272.283px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Progress Remark: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Progress Remark</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 178.967px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Actual Date of Completion: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Actual Date of Completion</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 105.517px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Check Out Date: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Check Out Date</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 223.767px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Repair Status: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Repair Status</div></th><th class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" style="width: 107.733px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Payment Status: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Payment Status</div></th><th style="width: 176.483px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" class="sorting" aria-controls="editable_table" rowspan="1" colspan="1" aria-label="WO Status: activate to sort column ascending"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">WO Status</div></th><th class="rowaction sorting_disabled" rowspan="1" colspan="1" style="width: 96.3333px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Action"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Action</div></th><th class="sorting_disabled" rowspan="1" colspan="1" style="width: 98.1667px; padding-top: 0px; padding-bottom: 0px; border-top-width: 0px; border-bottom-width: 0px; height: 0px;" aria-label="Repair Service"><div class="dataTables_sizing" style="height: 0px; overflow: hidden;">Repair Service</div></th></tr>
                </thead>
            
                <tbody>
                                        

                <tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">460</td><td>18-Apr-2022</td><td>PT. Angso Duo Telekomunikasi 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown460 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="" data-toggle="dropdown" aria-expanded="false"></a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Unit, Carryying case, Battre</td><td>Bani</td><td></td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>18-Apr-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>18-Apr-2022</td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#ffd966;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown460 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="2" data-toggle="dropdown" aria-expanded="false">On Progress by TME</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="460" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="460" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="460" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="460" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="460" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="460" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="460" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="460" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #ffd966;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown460 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="1" data-toggle="dropdown" aria-expanded="false">WO not created</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="460" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(460)"><i class="fas fa-trash-alt"></i></a><form id="formdelete460" action="http://localhost:8079/checkbook/460" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/460">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/460" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">459</td><td>18-Apr-2022</td><td>PT. Upaya Tehnik
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown459 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Unit, Carryying case,</td><td>Ferry</td><td></td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>18-Apr-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>18-Apr-2022</td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown459 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="459" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="459" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="459" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="459" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="459" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="459" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="459" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="459" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown459 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="459" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(459)"><i class="fas fa-trash-alt"></i></a><form id="formdelete459" action="http://localhost:8079/checkbook/459" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/459">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/459" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">458</td><td>13-Apr-2022</td><td>PT Sarana Mitra Persada
</td><td>Faudrial</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown458 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00040069</td><td>2045001150</td><td>Unit, Carryying case, Battre</td><td>Ferry</td><td>Pak Toto</td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>13-Apr-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>13-Apr-2022</td><td>13-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown458 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="458" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="458" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="458" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="458" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="458" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="458" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="458" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="458" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown458 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="458" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(458)"><i class="fas fa-trash-alt"></i></a><form id="formdelete458" action="http://localhost:8079/checkbook/458" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/458">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/458" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">457</td><td>08-Apr-2022</td><td>PT. Putra Bistel Solusindo
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown457 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00039633</td><td></td><td>Unit, Carryying case, Battre</td><td>Hendrik</td><td>dodi irawan</td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Heavy</td><td>13-Apr-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td></td><td>14-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown457 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="457" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="457" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="457" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="457" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="457" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="457" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="457" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="457" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown457 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="457" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(457)"><i class="fas fa-trash-alt"></i></a><form id="formdelete457" action="http://localhost:8079/checkbook/457" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/457">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/457" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">456</td><td>07-Apr-2022</td><td>PT. Mutiara Sentosa
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown456 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Tas otdr dan unit</td><td>Hendrik</td><td></td><td></td><td>mati total</td><td>Check maindboard</td><td>Moderate</td><td>12-Apr-2022</td><td></td><td></td><td>ganti LCD</td><td>11-Apr-2022</td><td>14-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown456 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="456" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="456" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="456" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="456" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="456" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="456" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="456" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="456" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown456 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="456" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(456)"><i class="fas fa-trash-alt"></i></a><form id="formdelete456" action="http://localhost:8079/checkbook/456" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/456">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/456" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">455</td><td>07-Apr-2022</td><td>PT. Mutiara Sentosa 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown455 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00036182</td><td></td><td>Unit, Carryying case, Cliver, striper</td><td>Hendrik</td><td></td><td></td><td>Monitor warning kode eror 7ff8</td><td>pasang ulang flexibel monitor</td><td>Light</td><td>12-Apr-2022</td><td></td><td></td><td>pasang ulang flexibel monitor</td><td>11-Apr-2022</td><td>14-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown455 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="455" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="455" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="455" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="455" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="455" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="455" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="455" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="455" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown455 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="455" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(455)"><i class="fas fa-trash-alt"></i></a><form id="formdelete455" action="http://localhost:8079/checkbook/455" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/455">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/455" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">454</td><td>15-Mar-2022</td><td>PT. Adimas Cipta Karya Pratama
</td><td>Yundi</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown454 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="" data-toggle="dropdown" aria-expanded="false"></a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Tas otdr, unit otdr</td><td>Micki</td><td></td><td></td><td>Tidak bisa mengukur/tidak ada trace OTDR</td><td></td><td>Moderate</td><td></td><td></td><td></td><td></td><td></td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#fff2cc;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown454 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">On Progress by Principal</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="454" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="454" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="454" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="454" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="454" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="454" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="454" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="454" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #fff2cc;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown454 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="1" data-toggle="dropdown" aria-expanded="false">WO not created</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="454" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(454)"><i class="fas fa-trash-alt"></i></a><form id="formdelete454" action="http://localhost:8079/checkbook/454" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/454">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/454" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">453</td><td>21-Mar-2022</td><td>PT. Utama Akses Prima
</td><td>Yundi</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown453 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Tas otdr, unit otdr</td><td>Hendrik</td><td></td><td></td><td>Layar bergaris</td><td>Ganti LCD/monitor</td><td>Moderate</td><td>12-Apr-2022</td><td></td><td></td><td>Ganti Lcd/Monitor</td><td>08-Apr-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown453 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="453" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="453" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="453" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="453" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="453" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="453" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="453" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="453" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown453 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="453" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(453)"><i class="fas fa-trash-alt"></i></a><form id="formdelete453" action="http://localhost:8079/checkbook/453" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/453">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/453" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">452</td><td>08-Apr-2022</td><td>PT. Garuda Mitra Solusi
</td><td>Faudrial</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown452 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00040085</td><td>2045001148</td><td>Unit,battre, AC adapter, Box</td><td>Micki</td><td>Pak Hermanto</td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>08-Apr-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>08-Apr-2022</td><td>14-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown452 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="452" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="452" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="452" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="452" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="452" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="452" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="452" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="452" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown452 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="452" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(452)"><i class="fas fa-trash-alt"></i></a><form id="formdelete452" action="http://localhost:8079/checkbook/452" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/452">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/452" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">451</td><td>06-Apr-2022</td><td>PT. Upaya Tehnik</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown451 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="1" data-toggle="dropdown" aria-expanded="false">Parts and Services</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00020598</td><td>adfffdf</td><td>unit,battre,box</td><td>Ferry</td><td></td><td></td><td>LCD/Monitor Pecah</td><td>Ganti LCD/monitor</td><td>Moderate</td><td>13-Apr-2022</td><td></td><td></td><td></td><td></td><td>23-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#ffd966;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown451 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="2" data-toggle="dropdown" aria-expanded="false">On Progress by TME</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="451" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="451" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="451" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="451" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="451" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="451" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="451" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="451" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #ffd966;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown451 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="451" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(451)"><i class="fas fa-trash-alt"></i></a><form id="formdelete451" action="http://localhost:8079/checkbook/451" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/451">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/451" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">450</td><td>06-Apr-2022</td><td>PT. Upaya Tehnik
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown450 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00025238</td><td></td><td>unit,battre,box</td><td>Ferry</td><td></td><td></td><td>LCD/Monitor Pecah</td><td>Ganti LCD/monitor</td><td>Moderate</td><td>13-Apr-2022</td><td></td><td></td><td></td><td></td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#ffd966;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown450 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="2" data-toggle="dropdown" aria-expanded="false">On Progress by TME</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="450" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="450" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="450" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="450" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="450" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="450" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="450" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="450" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #ffd966;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown450 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="450" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(450)"><i class="fas fa-trash-alt"></i></a><form id="formdelete450" action="http://localhost:8079/checkbook/450" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/450">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/450" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">449</td><td>06-Apr-2022</td><td>PT. Mutiara Agung Perkasa
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown449 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00040847</td><td></td><td>unit, battre,Ac adapter box</td><td>Hendrik</td><td></td><td></td><td>Can't splice/VY Geser</td><td>Setting motor VY</td><td>Moderate</td><td>11-Apr-2022</td><td></td><td></td><td>setting motor VY</td><td>07-Apr-2022</td><td>08-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown449 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="449" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="449" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="449" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="449" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="449" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="449" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="449" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="449" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown449 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="449" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(449)"><i class="fas fa-trash-alt"></i></a><form id="formdelete449" action="http://localhost:8079/checkbook/449" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/449">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/449" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">448</td><td>04-Apr-2022</td><td>PT. Mutiara Agung Perkasa 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown448 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00038099</td><td></td><td>unit, battre,Ac adapter box</td><td>Hendrik</td><td></td><td></td><td>LCD MATI</td><td>Ganti LCD/monitor</td><td>Moderate</td><td>11-Apr-2022</td><td></td><td></td><td>Ganti LCD</td><td>13-Apr-2022</td><td>08-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown448 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="448" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="448" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="448" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="448" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="448" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="448" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="448" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="448" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown448 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="448" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(448)"><i class="fas fa-trash-alt"></i></a><form id="formdelete448" action="http://localhost:8079/checkbook/448" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/448">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/448" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">447</td><td>30-Mar-2022</td><td>PT. Fajar Mitra Krida Abadi
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown447 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00045743</td><td></td><td>Unit,battre, AC adapter, Box</td><td>Micki</td><td></td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>31-Mar-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>31-Mar-2022</td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#6aa84f;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown447 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="4" data-toggle="dropdown" aria-expanded="false">Repair completed, not returned yet</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="447" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="447" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="447" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="447" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="447" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="447" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="447" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="447" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #6aa84f;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown447 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="447" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(447)"><i class="fas fa-trash-alt"></i></a><form id="formdelete447" action="http://localhost:8079/checkbook/447" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/447">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/447" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">446</td><td>28-Mar-2022</td><td>PT. Citra Swakarsa
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown446 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Tas otdr</td><td>Hendrik</td><td></td><td></td><td>Layar Blank tidak mau muncul menu</td><td></td><td>Moderate</td><td></td><td></td><td></td><td></td><td></td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#6aa84f;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown446 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="4" data-toggle="dropdown" aria-expanded="false">Repair completed, not returned yet</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="446" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="446" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="446" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="446" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="446" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="446" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="446" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="446" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #6aa84f;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown446 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="446" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(446)"><i class="fas fa-trash-alt"></i></a><form id="formdelete446" action="http://localhost:8079/checkbook/446" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/446">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/446" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">445</td><td>28-Mar-2022</td><td>PT. Citra Swakarsa
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown445 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="4" data-toggle="dropdown" aria-expanded="false">Warranty Void</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00025928</td><td></td><td>Unit,battre, AC adapter, Box</td><td>Hendrik</td><td></td><td></td><td>Mati total</td><td>Ganti maindboard</td><td>Heavy</td><td></td><td></td><td></td><td></td><td></td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#ea9999;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown445 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="1" data-toggle="dropdown" aria-expanded="false">Wait Approval</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="445" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="445" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="445" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="445" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="445" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="445" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="445" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="445" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #ea9999;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown445 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="2" data-toggle="dropdown" aria-expanded="false">WO created - wait approval</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="445" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(445)"><i class="fas fa-trash-alt"></i></a><form id="formdelete445" action="http://localhost:8079/checkbook/445" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/445">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/445" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">444</td><td>29-Mar-2022</td><td>PT. Borneo Sarana Teknik
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown444 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="4" data-toggle="dropdown" aria-expanded="false">Warranty Void</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>unit, battre, Ac adapter(bukan original)</td><td>Ferry</td><td></td><td></td><td>LCD/Monitor Pecah</td><td>Ganti L:CD/Monitor</td><td>Moderate</td><td>01-Apr-2022</td><td></td><td></td><td></td><td></td><td>14-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown444 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="444" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="444" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="444" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="444" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="444" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="444" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="444" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="444" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown444 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="444" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(444)"><i class="fas fa-trash-alt"></i></a><form id="formdelete444" action="http://localhost:8079/checkbook/444" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/444">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/444" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">443</td><td>29-Mar-2022</td><td>PT. Borneo Sarana Teknik
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown443 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00039302</td><td></td><td>unit, battre, Ac adapter</td><td>Ferry</td><td></td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>29-Mar-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>29-Mar-2022</td><td>14-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown443 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="443" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="443" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="443" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="443" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="443" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="443" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="443" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="443" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown443 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="443" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(443)"><i class="fas fa-trash-alt"></i></a><form id="formdelete443" action="http://localhost:8079/checkbook/443" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/443">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/443" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">442</td><td>28-Mar-2022</td><td>PT. Citra Utama Insani 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown442 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>unit, Carrying case, tanpa batre</td><td>Hendrik</td><td></td><td></td><td>VY motor tidak bergerak</td><td>Chack mainbord</td><td>Moderate</td><td>08-Apr-2022</td><td></td><td></td><td>pembersihhan pada maindboard</td><td>11-Apr-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown442 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="442" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="442" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="442" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="442" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="442" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="442" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="442" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="442" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown442 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No WO - FOC</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="442" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(442)"><i class="fas fa-trash-alt"></i></a><form id="formdelete442" action="http://localhost:8079/checkbook/442" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/442">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/442" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">441</td><td>21-Mar-2022</td><td>PT. Utama Akses Prima 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown441 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>unit,box</td><td>Hendrik</td><td></td><td></td><td>Can't splice</td><td>Adjust Fiber Alignment and tool cleaning</td><td>Light</td><td>25-Mar-2022</td><td></td><td></td><td>Already Adjust Fiber Alignment</td><td>25-Mar-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown441 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="441" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="441" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="441" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="441" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="441" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="441" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="441" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="441" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown441 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="441" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(441)"><i class="fas fa-trash-alt"></i></a><form id="formdelete441" action="http://localhost:8079/checkbook/441" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/441">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/441" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">440</td><td>25-Mar-2022</td><td>PT. Quantum Nusatama 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown440 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00010606</td><td></td><td>unit,battre, box</td><td>Ferry</td><td></td><td></td><td>LED harness mati</td><td>Replace LED Harness</td><td>Moderate</td><td>31-Mar-2022</td><td></td><td></td><td>ganti LED Harness</td><td>05-Apr-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown440 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="440" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="440" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="440" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="440" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="440" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="440" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="440" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="440" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown440 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="440" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(440)"><i class="fas fa-trash-alt"></i></a><form id="formdelete440" action="http://localhost:8079/checkbook/440" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/440">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/440" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">439</td><td>25-Mar-2022</td><td>PT. Quantum Nusatama
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown439 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>00025956</td><td></td><td>Unit,Battre</td><td>Ferry</td><td></td><td></td><td>V-groove patah</td><td>Replace V-groove</td><td>Moderate</td><td>31-Mar-2022</td><td></td><td></td><td>Ganti aligment unit/V-groove</td><td>05-Apr-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown439 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="439" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="439" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="439" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="439" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="439" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="439" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="439" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="439" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown439 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="439" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(439)"><i class="fas fa-trash-alt"></i></a><form id="formdelete439" action="http://localhost:8079/checkbook/439" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/439">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/439" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">438</td><td>24-Mar-2022</td><td>PT. Quantum Nusatama 
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown438 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>20060220F</td><td></td><td>unit,battre, box</td><td>Ferry</td><td>Ibu Rani</td><td></td><td>mati total</td><td>Ganti Pawer bord dan port charger</td><td>Moderate</td><td>31-Mar-2022</td><td></td><td></td><td>Ganti Pawer bord dan port charger</td><td>25-Mar-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown438 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="438" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="438" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="438" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="438" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="438" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="438" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="438" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="438" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown438 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="438" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(438)"><i class="fas fa-trash-alt"></i></a><form id="formdelete438" action="http://localhost:8079/checkbook/438" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/438">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/438" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="even"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">437</td><td>21-Feb-2019</td><td>PT. Mitra Akses Solusindo
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown437 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="6" data-toggle="dropdown" aria-expanded="false">Under Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td></td><td></td><td>Unit,dan Tas</td><td>Hendrik</td><td></td><td></td><td>LCD Faulty</td><td>Ganti LCD</td><td>Light</td><td>21-Feb-2019</td><td></td><td></td><td>Ganti LCD</td><td>21-Feb-2019</td><td></td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#ea9999;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown437 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="1" data-toggle="dropdown" aria-expanded="false">Wait Approval</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="437" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="437" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="437" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="437" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="437" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="437" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="437" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="437" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #ea9999;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown437 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="2" data-toggle="dropdown" aria-expanded="false">WO created - wait approval</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="437" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(437)"><i class="fas fa-trash-alt"></i></a><form id="formdelete437" action="http://localhost:8079/checkbook/437" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/437">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/437" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr><tr role="row" class="odd"><td class=" dt-control stickcol1"></td><td class="stickcol2 sorting_1">436</td><td>24-Mar-2022</td><td>PT. Quantum Nusatama
</td><td>Andy</td><td>
                                <div id="wsstatusdropdown" class="dropdown">
                                    <a href="" style="background-color: #fff;
                                    border: 1px solid #ccc;
                                    color: #333; padding: 0.575rem 0.75rem;
                                    line-height: 1.5;" class="valuewsstatusdropdown436 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">No Warranty</a>
                                    <div class="dropdown-menu"><a class="wsstatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="1" href="#">Parts and Services</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="2" href="#">Parts Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="3" href="#">Service Only</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="4" href="#">Warranty Void</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="5" href="#">No Warranty</a><a class="wsstatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="6" href="#">Under Warranty</a>
                                    </div>
                                </div>
                            </td><td>20110106F</td><td></td><td>unit,battre</td><td>Ferry</td><td>Ibu Rani</td><td></td><td>Mati total</td><td>perbaiki Pawer bord dan ganti port charger</td><td>Moderate</td><td>31-Mar-2022</td><td></td><td></td><td>perbaiki Pawer Board dan ganti Port charger</td><td>24-Mar-2022</td><td>11-Apr-2022</td><td>
                                    <div id="repairstatusdropdown" class="dropdown">
                                        <a href="" style="background-color:#b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuerepairstatusdropdown436 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="5" data-toggle="dropdown" aria-expanded="false">Repair completed and returned</a>
                                        <div class="dropdown-menu"><a style="background-color:#ea9999; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ea9999" data-color="#000" data-idcheckbook="436" data-idstatus="1" href="#">Wait Approval</a><a style="background-color:#ffd966; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffd966" data-color="#000" data-idcheckbook="436" data-idstatus="2" href="#">On Progress by TME</a><a style="background-color:#fff2cc; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#fff2cc" data-color="#000" data-idcheckbook="436" data-idstatus="3" href="#">On Progress by Principal</a><a style="background-color:#6aa84f; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#6aa84f" data-color="#000" data-idcheckbook="436" data-idstatus="4" href="#">Repair completed, not returned yet</a><a style="background-color:#b6d7a8; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#b6d7a8" data-color="#000" data-idcheckbook="436" data-idstatus="5" href="#">Repair completed and returned</a><a style="background-color:#ffffff; color: #000;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#000" data-idcheckbook="436" data-idstatus="6" href="#">Repair cancel</a><a style="background-color:#ffffff; color: #ff005d;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#ff005d" data-idcheckbook="436" data-idstatus="7" href="#">Repair cancel and not returned yet</a><a style="background-color:#ffffff; color: #6aa84f;" class="repairstatusclicked dropdown-item" data-backcolor="#ffffff" data-color="#6aa84f" data-idcheckbook="436" data-idstatus="8" href="#">Repair cancel and returned</a>
                                        </div>
                                    </div>
                                </td><td></td><td>
                                    <div id="wostatusdropdown" class="dropdown">
                                        <a href="" style="background-color: #b6d7a8;
                                        border: 1px solid #ccc;
                                        color: #000; padding: 0.575rem 0.75rem;
                                        line-height: 1.5;" class="valuewostatusdropdown436 btn btn-white btn-sm btn-rounded dropdown-toggle" data-idstatus="3" data-toggle="dropdown" aria-expanded="false">WO approved</a>
                                        <div class="dropdown-menu"><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="1" href="#">WO not created</a><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="2" href="#">WO created - wait approval</a><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="3" href="#">WO approved</a><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="4" href="#">WO approved - PO Already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="5" href="#">No WO - FOC</a><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="6" href="#">No WO- Have PO already</a><a class="wostatusclicked dropdown-item" data-idcheckbook="436" data-idstatus="7" href="#">Repair cancel</a>
                                        </div>
                                    </div>
                                </td><td class=" rowaction"><a class="deleteclicked btn btn-danger" href="#" onclick="conformdelete(436)"><i class="fas fa-trash-alt"></i></a><form id="formdelete436" action="http://localhost:8079/checkbook/436" method="POST" class="mr-2">
                                        <input type="hidden" name="_token" value="9vXjECwpKZD7QHgZPF1sYSmc8sSMpHsTZ9wMXmq9"><input type="hidden" name="_method" value="DELETE"></form>                    
                                    <a class="btn btn-warning mr-1" style="display: initial !important;" href="http://localhost:8079/checkbook/edit/436">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td><td>
                                    <div class="btn-group">
                                        <a target="_blank" href="http://localhost:8079/pdf/receipt/436" class=" btn btn-info fas fa-file-pdf">
                                             &nbsp;Receipt  
                                        </a>
                                    </div>
                                </td></tr></tbody>
            </table></div></div></div><div class="row"><div class="col-md-5 col-12"><div class="dataTables_info" id="editable_table_info" role="status" aria-live="polite">Showing 1 to 25 of 460 entries</div></div><div class="col-md-7 col-12"><div class="dataTables_paginate paging_simple_numbers" id="editable_table_paginate"><ul class="pagination"><li class="paginate_button page-item previous disabled" id="editable_table_previous"><a href="#" aria-controls="editable_table" data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li><li class="paginate_button page-item active"><a href="#" aria-controls="editable_table" data-dt-idx="1" tabindex="0" class="page-link">1</a></li><li class="paginate_button page-item "><a href="#" aria-controls="editable_table" data-dt-idx="2" tabindex="0" class="page-link">2</a></li><li class="paginate_button page-item "><a href="#" aria-controls="editable_table" data-dt-idx="3" tabindex="0" class="page-link">3</a></li><li class="paginate_button page-item "><a href="#" aria-controls="editable_table" data-dt-idx="4" tabindex="0" class="page-link">4</a></li><li class="paginate_button page-item "><a href="#" aria-controls="editable_table" data-dt-idx="5" tabindex="0" class="page-link">5</a></li><li class="paginate_button page-item disabled" id="editable_table_ellipsis"><a href="#" aria-controls="editable_table" data-dt-idx="6" tabindex="0" class="page-link">…</a></li><li class="paginate_button page-item "><a href="#" aria-controls="editable_table" data-dt-idx="7" tabindex="0" class="page-link">19</a></li><li class="paginate_button page-item next" id="editable_table_next"><a href="#" aria-controls="editable_table" data-dt-idx="8" tabindex="0" class="page-link">Next</a></li></ul></div></div></div></div>   

        </div>        
        <!-- /.card-body -->
    </div>
    <!-- /.card-footer -->
        </div>
    </div>
</body>
</html>