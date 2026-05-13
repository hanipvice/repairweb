<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">

<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
	<style type="text/css">
		body,div,table,thead,tbody,tfoot,tr,th,td,p { font-family:"helvetica"; font-size:9px; padding:2px; }
		a.comment-indicator:hover + comment { background:#ffd; position:absolute; display:block; border:0.01em solid black; padding:0.5em;  } 
		a.comment-indicator { background:red; display:inline-block; border:0.01em solid black; width:0.5em; height:0.5em;  } 
		comment { display:none;  } 
		.brd { border: 0.01em solid #000000; }
	</style>
	
</head>

<body>
	<div  style="width: 100%;">
		<table cellspacing="0" border="0" width="99%">
			<thead>
				<tr>
					<th style="width:30%;"></th>
					<th style="width:10%;"></th>
					<th style="width:22%;"></th>
					<th style="width:7%;"></th>
					<th style="width:20%;"></th>
					<th style="width:18%;"></th>					
					<th style="width:22%;"></th>					
				</tr>
			</thead>
			<tr>
				<td colspan=3 rowspan=6 align="left" valign=bottom><font color="#000000"><br><img style="float: left;" src="data:image/png;base64,{{ $image }}" width=200>
				</font></td>
				<td colspan=4><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td colspan=7 align="right" valign=bottom><font size=6 color="#4A86E8">REPAIR WORK ORDER</font></td>
			</tr>
			<tr>
				<td colspan=2></td>
				<td align="left"><font color="#000000">WO NO.</font></td>
				<td align="left"><u><font color="#515151">{{ $dataworkorder->wo_no }}</font></u></td>
			</tr>
			<tr>
				<td colspan=2></td>
				<td align="left"><font  color="#000000">WO DATE</font></td>
				<td align="left"><font color="#515151">{{ str_replace("-", " ", $dataworkorder->wo_date) }}</font></td>
			</tr>
			<tr>
				<td colspan=2></td>
				<td align="left"><font color="#000000">PREPARED BY</font></td>
				<td align="left"><font color="#515151">{{ $dataworkorder->staff_name }}</font></td>
			</tr>
			<tr>
				<td colspan=2></td>
				<td align="left">SALES ACCOUNT</font></td>
				<td align="left"><font color="#515151">{{ $dataworkorder->cbstaff_name }}</font></td>
				<td></td>
			</tr>
			<tr>
				<td colspan=2 align="left" valign=bottom><font size="8px" color="#4a86e8">PT. Media Artha Persada
					Kompleks Artha Gading Niaga Blok A30-31
					Jl. Boulevard Artha Gading - Kelapa Gading, Jakarta 14240
					www.telemedia.id</font></td>
				<td colspan=5></td>
			</tr>
			<tr>
				<td height="20" colspan=4 align="left" valign=bottom><b><font size=1 color="#4A86E8">TOOL INFORMATION</font></b></td>
				<td align="left" colspan=3 valign=bottom><b><font size=1 color="#4A86E8">BILL TO</font></b></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">BRAND</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->brand_name }}</font></td>
				<td></td>
				<td  class="brd" align="left" valign=top><font color="#000000">COMPANY NAME</font></td>
				<td  class="brd" colspan=2 align="left" valign=top><font color="#515151">{{ $dataworkorder->customer_name }}</font></td>
				<td></td>	
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">TYPE</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->type_unit }}</font></td>
				<td></td>
				<td  class="brd" rowspan=4 align="left" valign=top><font color="#000000">COMPANY ADDRESS</font></td>
				<td  class="brd" colspan=2 rowspan=4 align="left" valign=top><font color="#515151">{{ $dataworkorder->company_address }}</font></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">MODEL</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->model }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">UNIT SERIAL NO.</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom sdval="725915670006"><font color="#515151">{{ $dataworkorder->unit_sn }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">BATTERY</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->battery_sn }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">ADAPTOR</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->adaptors }}</font></td>
				<td></td>
				<td  class="brd" rowspan=4 align="left" valign=top><font color="#000000">SHIPMENT ADDRESS <br>(If different with company address)</font></td>
				<td  class="brd" colspan=2 rowspan=4 align="left" valign=top><font color="#515151">{{ $dataworkorder->shipment_address_if_different }}</font></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">OTHERS</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->others }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">WARRANTY EXPIRE DATE</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom sdval="44227"><font color="#515151">{{ str_replace("-", " ", $dataworkorder->warranty_exp_date) }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">STATUS WARRANTY</font></td>
				<td  class="brd" colspan=2 align="left" valign=bottom><font color="#515151">{{ $dataworkorder->wstatus }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td colspan=7 height="20" align="left" valign=bottom><b><font size=1 color="#4A86E8">WORK INFORMATION</font></b></td>
			</tr>
			<tr>
				<td colspan=7 style="border-right: 0.01em solid #000000; border-top: 0.01em solid #000000; border-left: 0.01em solid #000000" height="8" align="left" valign=top><font color="#000000">PROBLEM DESCRIPTION</font></td>
				<td></td>
			</tr>
			<tr>
				<td class="brd" colspan=7 height="30" align="left" valign=top><font color="#515151">{{ $dataworkorder->problem_desc }}</font></td>
				<td></td>
			</tr>
			<tr>
				<td style="border-left: 0.01em solid #000000; border-right: 0.01em solid #000000" colspan=7 height="8" align="left" valign=top><font color="#000000">ACTION PLAN</font></td>
				<td></td>
			</tr>
			<tr>
				<td class="brd" colspan=7 height="30" align="left" valign=top><font color="#515151">{{ $dataworkorder->action_plan }}</font></td>
				<td></td>
			</tr>

		</table>
		<table cellspacing="0" border="0" width="99%">
			<thead>
				<tr>
					<th style="width:20%;"></th>
					<th style="width:15%;"></th>
					<th style="width:30%;"></th>
					<th style="width:7%;"></th>
					<th style="width:15%;"></th>
					<th style="width:15%;"></th>					
					<th style="width:30%;"></th>					
				</tr>
			</thead>
			<tr>
				<td height="15" colspan=7 align="left" valign=bottom><b><font size=1 color="#4A86E8">COST ESTIMATION</font></b></td>
			</tr>
			<tr>
				<td  class="brd" colspan=2 height="8"><b><font color="#000000">SERVICES AND SHIPMENT</font></b></td>
				<td  class="brd"><b><font color="#000000">DESCRIPTION</font></b></td>
				<td  class="brd" align="center"><b><font color="#000000">QTY</font></b></td>
				<td  class="brd" align="right"><b><font color="#000000">PRICE</font></b></td>
				<td  class="brd" align="right"><b><font color="#000000">LINE TOTAL</font></b></td>
				<td  class="brd" align="left"><b><font color="#000000">REMARK</font></b></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000">REPAIR SERVICES</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000">{{ $dataworkorder->category }}</font></td>
				<td  class="brd" align="center" valign=top sdval="1"><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top sdval="4000000" ><font color="#515151">{{ number_format((int)$dataworkorder->service_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top sdval="4000000" ><font color="#515151">{{ number_format((int)$dataworkorder->service_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@if  ( $dataworkorder->domestic_shipment_price !='' && $dataworkorder->domestic_shipment_price !='0')
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000">DOMESTIC  SHIPMENT</font></td>
				<td  class="brd" align="left" valign=top><font color="#515151">{{ $dataworkorder->domestic_shipment_description }}</font></td>
				<td  class="brd" align="center" valign=top><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top><font color="#515151">{{ number_format((int)$dataworkorder->domestic_shipment_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top sdval="0" ><font color="#515151">{{ number_format((int)$dataworkorder->domestic_shipment_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@else
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>			
			@endif
			@if  ( $dataworkorder->foreign_shipment_price !='' && $dataworkorder->foreign_shipment_price !='0')
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000">FOREIGN SHIPMENT</font></td>
				<td  class="brd" align="left" valign=top><font color="#515151">{{ $dataworkorder->foreign_shipment_description }}</font></td>
				<td  class="brd" align="center" valign=top sdval="1"><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top><font color="#515151">{{ number_format((int)$dataworkorder->foreign_shipment_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top><font color="#515151">{{ number_format((int)$dataworkorder->foreign_shipment_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@else
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			@endif
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			<tr>
				<td height="8" colspan=2 align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000">TOTAL SERVICES AND SHIPMENT</font></b></td>
				<td align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000"><br></font></b></td>
				<td align="center" valign=top bgcolor="#EFEFEF"><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" ><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" sdval="5195000" ><b><font color="#000000">{{ number_format((int)($dataworkorder->shipment_price + $dataworkorder->total_service),0,',','.') }}</font></b></td>
				<td align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000">IDR</font></b></td>
			</tr>
			<tr>
				<td height="8" colspan=7 align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><b><font color="#000000">PARTS AND MATERIALS</font></b></td>
				<td  class="brd" align="left" valign=top><b><font color="#000000">DESCRIPTION</font></b></td>
				<td  class="brd" align="center" valign=top><b><font color="#000000">QTY</font></b></td>
				<td  class="brd" align="right" valign=top ><b><font color="#000000">PRICE</font></b></td>
				<td  class="brd" align="right" valign=top ><b><font color="#000000">LINE TOTAL</font></b></td>
				<td  class="brd" align="left" valign=top><b><font color="#000000">REMARK</font></b></td>
				<td></td>
			</tr>
			@if  ( $dataworkorder->part_1_price !='' && $dataworkorder->part_1_price !='0')
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000">{{ $dataworkorder->part_1_name }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td  class="brd" align="center" valign=top sdval="1"><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top sdval="3825000" ><font color="#515151">{{ number_format((int)$dataworkorder->part_1_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top sdval="3825000" ><font color="#515151">{{ number_format((int)$dataworkorder->part_1_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@else
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			@endif
            @if  ( $dataworkorder->part_2_price !='' && $dataworkorder->part_2_price !='0')
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#515151">{{ $dataworkorder->part_2_name }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top ><font color="#515151">{{ number_format((int)$dataworkorder->part_2_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top sdval="0" ><font color="#515151">{{ number_format((int)$dataworkorder->part_2_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@else
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			@endif

			@if  ( $dataworkorder->part_3_price !='' && $dataworkorder->part_3_price !='0')
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000">{{ $dataworkorder->part_3_name }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td  class="brd" align="center" valign=top sdval="1"><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top sdval="3825000" ><font color="#515151">{{ number_format((int)$dataworkorder->part_3_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top sdval="3825000" ><font color="#515151">{{ number_format((int)$dataworkorder->part_3_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@else
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			@endif
            @if  ( $dataworkorder->part_4_price !='' && $dataworkorder->part_4_price !='0')
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#515151">{{ $dataworkorder->part_4_name }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000">1</font></td>
				<td  class="brd" align="right" valign=top ><font color="#515151">{{ number_format((int)$dataworkorder->part_4_price,0,',','.') }}</font></td>
				<td  class="brd" align="right" valign=top sdval="0" ><font color="#515151">{{ number_format((int)$dataworkorder->part_4_price,0,',','.') }}</font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"></font></td>
				<td></td>
			</tr>
			@else
			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td></td>
			</tr>
			@endif

			<tr>
				<td  class="brd" colspan=2 height="8" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="center" valign=top><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="right" valign=top ><font color="#000000"><br></font></td>
				<td  class="brd" align="left" valign=top><font color="#000000"><br></font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td height="8" colspan=2 align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000">TOTAL PARTS AND MATERIALS</font></b></td>
				<td align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#EFEFEF" ><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" sdval="3825000" ><b><font color="#000000">{{ number_format((int)$dataworkorder->total_parts,0,',','.') }}</font></b></td>
				<td align="left" valign=top bgcolor="#EFEFEF"><b><font color="#000000">IDR</font></b></td>
			</tr>
			<tr>
				<td height="8" colspan=7 align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td height="8" colspan=1 align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000">TOTAL</font></b></td>
				<td align="right" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" ><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" sdval="9020000" ><b><font color="#000000">{{ number_format((int)$dataworkorder->grand_total,0,',','.') }}</font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000">IDR</font></b></td>
			</tr>
			<tr>
				<td height="8" colspan=1 align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000">PPN 11%</font></b></td>
				<td align="right" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" ><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" sdval="9020000" ><b><font color="#000000">{{ number_format((int)(($dataworkorder->grand_total * 11) / 100),0,',','.') }}</font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000">IDR</font></b></td>
			</tr>
			<tr>
				<td height="8" colspan=1 align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000">GRAND TOTAL</font></b></td>
				<td align="right" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" ><b><font color="#000000"><br></font></b></td>
				<td align="right" valign=top bgcolor="#EFEFEF" sdval="9020000" ><b><font color="#000000">{{ number_format((int)($dataworkorder->grand_total + ($dataworkorder->grand_total * 11) / 100),0,',','.') }}</font></b></td>
				<td align="left" valign=top bgcolor="#F3F3F3"><b><font color="#000000">IDR</font></b></td>
			</tr>
			<tr>
				<td height="16" colspan=7 align="left" valign=bottom><i><font color="#000000">Term and Conditions:</font></i></td>
			</tr>
			<tr>
				<td height="8" colspan=7 align="left" valign=bottom><i><font color="#000000">- 2 Weeks Repair Warranty for items under repair</font></i></td>
			</tr>
			<tr>
				<td height="29" colspan=7 align="left" valign=bottom><b><font size=1 color="#4A86E8">APPROVAL</font></b></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">PIC NAME</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $dataworkorder->approve_pic_name }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">PIC EMAIL </font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $dataworkorder->approve_pic_email }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">PIC MOBILE NO.</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $dataworkorder->approve_pic_mobile }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">DATE</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ str_replace("-", " ", $dataworkorder->check_out_date) }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" colspan=7 height="40" align="left" valign=top><font color="#000000">SIGNATURE</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
		</table>
	<div>
<!-- ************************************************************************** -->
</body>

</html>
