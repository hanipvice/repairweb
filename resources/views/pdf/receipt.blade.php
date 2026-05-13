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
					<th style="width:40%;"></th>
					<th style="width:10%;"></th>
					<th style="width:22%;"></th>
					<th style="width:7%;"></th>
					<th style="width:20%;"></th>
					<th style="width:16%;"></th>					
					<th style="width:24%;"></th>					
				</tr>
			</thead>
			<tr>
				<td colspan=3 rowspan=6 align="left" valign=bottom><font color="#000000"><br><img style="float: left;" src="data:image/png;base64,{{ $image }}" width=200>
				</font></td>
				<td colspan=4><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td colspan=7 align="right" valign=bottom><font size=5 color="#4A86E8">REPAIR SERVICE RECEIPT</font></td>
			</tr>
            <tr>
				<td colspan=7></td>
			</tr>
            <tr>
				<td colspan=7></td>
			</tr>
			<tr>
				<td colspan=2></td>
				<td align="left"><font color="#000000">WO NO.</font></td>
				<td align="left"><u><font color="#515151">{{ $datacheckbook->wo_no }}</font></u></td>
			</tr>
			<tr>
				<td colspan=2></td>
				<td align="left"><font  color="#000000">CHECK IN DATE</font></td>
				<td align="left"><font color="#515151">{{ str_replace("-", " ", $datacheckbook->check_in_date) }}</font></td>
			</tr>
			<tr>
				<td colspan=7 height="16" ></td>
			</tr>
			<tr>
				<td colspan=2 align="left" valign=bottom><font size="8px" color="#4a86e8">PT. Telemedia Mitra Erajaya
					Kompleks Artha Gading Niaga Blok A30-31
					Jl. Boulevard Artha Gading - Kelapa Gading, Jakarta 14240
					www.telemedia.id</font></td>
				<td colspan=5></td>
			</tr>
            <tr>
				<td height="20" colspan=7 align="left" valign=bottom><b><font size=1 color="#4A86E8">TOOL INFORMATION</font></b></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">BRAND</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->brand_name }}</font></td>
				<td></td>
				<td></td>	
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">TYPE</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->type_unit }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">MODEL</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->model }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">UNIT SERIAL NO.</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom sdval="725915670006"><font color="#515151">{{ $datacheckbook->unit_sn }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">BATTERY</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->battery_sn }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">ADAPTOR</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->adaptors }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">OTHERS</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->others }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">WARRANTY EXPIRE DATE</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom sdval="44227"><font color="#515151">{{ str_replace("-", " ", $datacheckbook->warranty_exp_date) }}</font></td>
				<td></td>
				<td></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=bottom><font color="#000000">STATUS WARRANTY</font></td>
				<td  class="brd" colspan=6 align="left" valign=bottom><font color="#515151">{{ $datacheckbook->wstatus }}</font></td>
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
				<td class="brd" colspan=7 height="30" align="left" valign=top><font color="#515151">{{ $datacheckbook->problem_desc }}</font></td>
				<td></td>
			</tr>

		</table>
		<table cellspacing="0" border="0" width="99%">
			<thead>
				<tr>
                    <th style="width:40%;"></th>
					<th style="width:10%;"></th>
					<th style="width:22%;"></th>
					<th style="width:7%;"></th>
					<th style="width:20%;"></th>
					<th style="width:16%;"></th>					
					<th style="width:24%;"></th>					
				</tr>
			</thead>
			
			<tr>
				<td height="15" colspan=7 align="left" valign=bottom><b><font size=1 color="#4A86E8">APPROVAL</font></b></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">PIC NAME</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $datacheckbook->approve_pic_name }}</font></td>
                <td></td>
            </tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">PIC EMAIL </font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $datacheckbook->approve_pic_email }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">PIC MOBILE NO.</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $datacheckbook->approve_pic_mobile }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">DATE</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ str_replace("-", " ", $datacheckbook->check_out_date) }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" colspan=7 height="40" align="left" valign=top><font color="#000000">SIGNATURE</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>

            <tr>
				<td height="15" colspan=7 align="left" valign=bottom><b><font size=1 color="#4A86E8"></font></b></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">SALES ACCOUNT</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $datacheckbook->staff_name }}</font></td>
				<td align="left" valign=top><font color="#000000"><br></font></td>
			</tr>
			<tr>
				<td  class="brd" height="8" align="left" valign=top><font color="#000000">RECEIVED BY</font></td>
				<td  class="brd" colspan=6 align="left" valign=top><font color="#515151">{{ $datacheckbook->receiced_by }}</font></td>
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
