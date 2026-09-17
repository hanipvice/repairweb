<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\AllProduct;
use App\Models\CheckBook;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        //$listBrand = Product::with("brand")->select("brand_id")->selectRaw("COUNT(*) as jumlahbrand")->groupBy("brand_id")->get();
        $listBrand = AllProduct::selectRaw("MERK as Brand")->selectRaw("COUNT(*) as jumlahbrand")
                    ->wherein('MERK', array('Joinwit','JETFIBER','Sumitomo','VIAVI'))
                    ->groupBy("MERK")->orderBy("jumlahbrand", "desc")->get();
        //dd($listBrand);
        $dataChartBrand = ["labels" => [], "datanya" => []];
        foreach($listBrand as $baris){
            $dataChartBrand["labels"][] = $baris->Brand;
            $dataChartBrand["datanya"][] = $baris->jumlahbrand;
        }
        $dataChartBrand["labels"] = "'".implode("','",$dataChartBrand["labels"])."'";
        $dataChartBrand["datanya"] = implode(",",$dataChartBrand["datanya"]);

        //$listType = Product::with("type")->select("type_id")->selectRaw("COUNT(*) as jumlahtype")->groupBy("type_id")->get();
        $listType = AllProduct::select("NAMA ITEM as type")->selectRaw("COUNT(*) as jumlahtype")->groupBy("NAMA ITEM")->orderBy("jumlahtype", "desc")->get();

        $dataChartType = ["labels" => [], "datanya" => []];
        foreach($listType as $type){
            $dataChartType["labels"][] = $type->type;
            $dataChartType["datanya"][] = $type->jumlahtype;
        }
        $dataChartType["labels"] = "'".implode("','",$dataChartType["labels"])."'";
        $dataChartType["datanya"] = implode(",",$dataChartType["datanya"]);

        $listRepairStatus = CheckBook::with("repairstat")->select("repair_status_id")->selectRaw("COUNT(*) as jumlahrepairstat")->groupBy("repair_status_id")->orderBy("jumlahrepairstat", "desc")->get();
        $dataChartRepairStatus = ["labels" => [], "datanya" => []];
        foreach($listRepairStatus as $repairstat){
            $dataChartRepairStatus["labels"][] = $repairstat->repairstat->status;
            $dataChartRepairStatus["datanya"][] = $repairstat->jumlahrepairstat;
        }
        $dataChartRepairStatus["labels"] = "'".implode("','",$dataChartRepairStatus["labels"])."'";
        $dataChartRepairStatus["datanya"] = implode(",",$dataChartRepairStatus["datanya"]);

        $listWoStatus = CheckBook::with("workorderstatus")->select("work_order_status_id")->selectRaw("COUNT(*) as jumlahwostat")->groupBy("work_order_status_id")->get();
        $dataChartWorkOrderStatus = ["labels" => [], "datanya" => []];
        foreach($listWoStatus as $wostat){
            $dataChartWorkOrderStatus["labels"][] = $wostat->workorderstatus->status;
            $dataChartWorkOrderStatus["datanya"][] = $wostat->jumlahwostat;
        }
        $dataChartWorkOrderStatus["labels"] = "'".implode("','",$dataChartWorkOrderStatus["labels"])."'";
        $dataChartWorkOrderStatus["datanya"] = implode(",",$dataChartWorkOrderStatus["datanya"]);

        $listPaymentStatus = CheckBook::select("payment_status_id", DB::raw('(case when status is null then "No Status" else status end) AS status'))->selectRaw("COUNT(*) as jumlahpaymentstatus")
        ->leftjoin('payment_statuses', 'check_books.payment_status_id', '=', 'payment_statuses.id')
        ->groupBy("payment_status_id", "status")->get();
        
        //$listPaymentStatus = WorkOrder::select("payment_status_id", DB::raw('(case when status is null then "No Status" else status end) AS status'))->selectRaw("COUNT(*) as jumlahpaymentstatus")
        //->leftjoin('payment_statuses', 'work_orders.payment_status_id', '=', 'payment_statuses.id')
        //->groupBy("payment_status_id", "status")->get();

        $dataChartPaymentStatus = ["labels" => [], "datanya" => []];
        foreach($listPaymentStatus as $paymentstatus){
            $dataChartPaymentStatus["labels"][] = $paymentstatus->status;
            $dataChartPaymentStatus["datanya"][] = $paymentstatus->jumlahpaymentstatus;
        }
        $dataChartPaymentStatus["labels"] = "'".implode("','",$dataChartPaymentStatus["labels"])."'";
        $dataChartPaymentStatus["datanya"] = implode(",",$dataChartPaymentStatus["datanya"]);

        $listCustomerName = DB::table('check_books')
        ->select(array('customer_names.customer_name', DB::raw('COUNT(check_books.id) as jumlahcustname')))
        ->join('product', 'check_books.product_id', '=', 'product.id')
        ->join('customer_names', 'product.customer_id', '=', 'customer_names.id')
        ->groupBy('customer_names.customer_name')
        ->orderBy('jumlahcustname', 'desc')
        ->get();
        
        $dataChartCustomerName = ["labels" => [], "datanya" => []];
        foreach($listCustomerName as $custname){
            $dataChartCustomerName["labels"][] = $custname->customer_name;
            $dataChartCustomerName["datanya"][] = $custname->jumlahcustname;
        }
        $dataChartCustomerName["labels"] = "'".implode("','",$dataChartCustomerName["labels"])."'";
        $dataChartCustomerName["datanya"] = implode(",",$dataChartCustomerName["datanya"]);


        $availabletool = DB::select('call get_availabletool()');

        $sumavailable = 0;
        $sumtotal = 0;
        foreach ($availabletool as $item) {
            $sumavailable += (int)$item->available;
            $sumtotal += (int)$item->total;
        }

        return view('welcome',[
            'data_chart_brand'=>$dataChartBrand,
            'data_chart_type'=>$dataChartType,
            'data_chart_repairstat'=>$dataChartRepairStatus,
            'data_chart_wostat'=>$dataChartWorkOrderStatus,
            'data_chart_paymentstatus'=>$dataChartPaymentStatus,
            'data_chart_customername'=>$dataChartCustomerName,
            'availabletool'=>$availabletool,
            'sumavailable'=>$sumavailable,
            'sumtotal'=>$sumtotal
        ]);
    }
}
