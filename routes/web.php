<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SendunNamaItemController;
use App\Http\Controllers\TumtecNamaItemController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Product1Controller;
use App\Http\Controllers\Product2Controller;
use App\Http\Controllers\Product3Controller;
use App\Http\Controllers\Product4Controller;
use App\Http\Controllers\Product5Controller;
use App\Http\Controllers\Product6Controller;
use App\Http\Controllers\Product7Controller;
use App\Http\Controllers\Product8Controller;
use App\Http\Controllers\Product9Controller;
use App\Http\Controllers\Product10Controller;
use App\Http\Controllers\Product11Controller;
use App\Http\Controllers\Product12Controller;
use App\Http\Controllers\Product13Controller;
use App\Http\Controllers\Product14Controller;
use App\Http\Controllers\Product15Controller;
use App\Http\Controllers\Product16Controller;
use App\Http\Controllers\Product17Controller;
use App\Http\Controllers\Product18Controller;
use App\Http\Controllers\Product19Controller;
use App\Http\Controllers\Product20Controller;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\CheckbookController;
use App\Http\Controllers\LoandataController;
use App\Http\Controllers\LoanbookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InputDataController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\WorkorderController;
use App\Http\Controllers\RepairStatusController;
use App\Http\Controllers\RepairCategoryController;
use App\Http\Controllers\WarrantyStatusController;
use App\Http\Controllers\WorkOrderStatusController;
use App\Http\Controllers\RepairStatusRepairController;
use App\Http\Controllers\LoanStatusReportController;
use App\Http\Controllers\HelpdeskController;
use App\Http\Controllers\HelpdeskGcaptchaController;
use App\Http\Controllers\UserAccessLogController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\SparepartAmbilController;
use App\Http\Controllers\SparepartStokController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',function() {
    return redirect()->route('dashboard');
});
//Auth::routes();
Route::get('/home', [DashboardController::class,'index'])->name('dashboard')->middleware('auth');

Route::get('/login', [LoginController::class,'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class,'store'])->middleware('throttle:10,1');
Route::post('/logout', [LoginController::class,'logout'])->name('logout')->middleware('auth');


Route::get('/checkbook', [CheckbookController::class,'index'])->name('checkbook')->middleware('auth');
Route::get('/checkbook/create', [CheckbookController::class,'create'])->name('checkbook.create')->middleware(['auth', 'role:administrator,staff']);
Route::post('/checkbook', [CheckbookController::class,'store'])->name('checkbook.store')->middleware('auth');
Route::get('/checkbook/edit/{id}', [CheckbookController::class,'edit'])->name('checkbook.edit')->middleware(['auth', 'role:administrator,staff']);
Route::delete('/checkbook/{id}', [CheckbookController::class,'destroy'])->name('checkbook.destroy')->middleware('auth');
Route::put('/checkbook/{id}', [CheckbookController::class,'update'])->name('checkbook.update')->middleware('auth');
Route::get('/checkbook/export', [CheckbookController::class,'export'])->name('checkbook.export')->middleware('auth');
Route::post('checkbooklist', [CheckbookController::class,'checkbooklist'])->name('checkbooklist')->middleware('auth');
//Route::post('checkbooklist','CheckbookController@checkbooklist')->name('checkbooklist');
Route::post('updatecheckbookwostatus',[CheckbookController::class,'updatecheckbookwostatus'])->name('updatecheckbookwostatus')->middleware('auth');
Route::post('updatecheckbookwsstatus',[CheckbookController::class,'updatecheckbookwsstatus'])->name('updatecheckbookwsstatus')->middleware('auth');
Route::post('updatecheckbookrepairstatus',[CheckbookController::class,'updatecheckbookrepairstatus'])->name('updatecheckbookrepairstatus')->middleware('auth');
Route::get('/cariproduct', [CheckbookController::class,'loadData'])->name('cariproduct')->middleware('auth');

Route::post('/getproductinformation',[CheckbookController::class,'getproductinformation'])->name('getproductinformation')->middleware('auth');
Route::post('getproductinformationdetail',[CheckbookController::class,'getproductinformationdetail'])->name('getproductinformationdetail')->middleware('auth');

// stok sparepart boleh dilihat semua peran
Route::get('sparepart/stok', [SparepartStokController::class,'stok'])->name('sparepart.stok')->middleware('auth');
Route::get('sparepart/perlu-dipesan', [SparepartStokController::class,'perluDipesan'])->name('sparepart.perlu-dipesan')->middleware('auth');

// Pesan, batal pesan, terima barang, catat keluar, dan kembalikan: staff dan
// administrator, ditahan DenyViewerWrites. Batas minimum dan kelola jenis part khusus administrator, dan karena middleware itu
// meloloskan staff, 'role:' di route inilah yang menahannya.
Route::post('sparepart/pesan', [SparepartStokController::class,'pesan'])->name('sparepart.pesan')->middleware('auth');
Route::delete('sparepart/pesan', [SparepartStokController::class,'batalPesan'])->name('sparepart.pesan.batal')->middleware('auth');
Route::post('sparepart/terima', [SparepartStokController::class,'terima'])->name('sparepart.terima')->middleware('auth');
Route::post('sparepart/keluar', [SparepartStokController::class,'keluar'])->name('sparepart.keluar')->middleware('auth');
Route::post('sparepart/kembali', [SparepartStokController::class,'kembali'])->name('sparepart.kembali')->middleware('auth');
Route::put('sparepart/jenis/{id}/batas', [SparepartStokController::class,'batas'])->name('sparepart.batas')->middleware(['auth', 'role:administrator'])->whereNumber('id');
Route::post('sparepart/jenis', [SparepartStokController::class,'simpanJenis'])->name('sparepart.jenis.simpan')->middleware(['auth', 'role:administrator']);
Route::put('sparepart/jenis/{id}', [SparepartStokController::class,'ubahJenis'])->name('sparepart.jenis.ubah')->middleware(['auth', 'role:administrator'])->whereNumber('id');

// Ambil part (teknisi). 'auth' wajib di setiap route di bawah sparepart/ambil:
// DenyViewerWrites meloloskan tamu, dan teknisi boleh menulis apa pun di bawahnya.
Route::middleware(['auth', 'role:administrator,staff,teknisi'])->group(function () {
    Route::get('sparepart/ambil', [SparepartAmbilController::class,'index'])->name('sparepart.ambil');
    Route::post('sparepart/ambil', [SparepartAmbilController::class,'simpan'])->name('sparepart.ambil.simpan');
    Route::delete('sparepart/ambil/{unitId}', [SparepartAmbilController::class,'batal'])->name('sparepart.ambil.batal')->whereNumber('unitId');
});

Route::get('/workorder', [WorkorderController::class,'index'])->name('workorder')->middleware('auth');
Route::get('/workorder/create', [WorkorderController::class,'create'])->name('workorder.create')->middleware('auth');
Route::post('/workorder', [WorkorderController::class,'store'])->name('workorder.store')->middleware('auth');
Route::get('/workorder/edit/{id}', [WorkorderController::class,'edit'])->name('workorder.edit')->middleware('auth');
Route::put('/workorder/{id}', [WorkorderController::class,'update'])->name('workorder.update')->middleware('auth');
Route::get('/exportworkorder', [WorkorderController::class,'export'])->name('workorder.export')->middleware('auth');
Route::post('workorderlist', [WorkorderController::class,'workorderlist'])->name('workorderlist')->middleware('auth');
Route::get('/cari', [WorkorderController::class,'loadData'])->name('loadData')->middleware('auth');
Route::post('sendemail',[WorkorderController::class,'sendemail'])->name('sendemail')->middleware('auth');
Route::get('/woprintreport', [WorkorderController::class,'woprint'])->name('woprintreport')->middleware('auth');

Route::get('/product', [ProductController::class,'index'])->name('product')->middleware('auth');
Route::get('/product/create', [ProductController::class,'create'])->name('product.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct', [ProductController::class,'productexport'])->name('exportproduct')->middleware('auth');
Route::get('/product/edit/{id}', [ProductController::class,'edit'])->name('product.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product/{id}', [ProductController::class,'update'])->name('product.update')->middleware('auth');
Route::post('/importproduct', [ProductController::class,'productimport'])->name('importproduct')->middleware('auth');
Route::post('/product', [ProductController::class,'store'])->name('product.store')->middleware('auth');
Route::post('productlist', [ProductController::class,'productlist'])->name('productlist')->middleware('auth');

Route::get('/brand', [BrandController::class,'index'])->name('brand')->middleware('auth');
Route::get('/brand/create', [BrandController::class,'create'])->name('brand.create')->middleware('auth');
Route::post('/brand', [BrandController::class,'store'])->name('brand.store')->middleware('auth');

Route::delete('/brand/{id}', [BrandController::class,'destroy'])->name('brand.destroy')->middleware('auth');
Route::get('/brand/edit/{id}', [BrandController::class,'edit'])->name('brand.edit')->middleware('auth');
Route::put('/brand/{id}', [BrandController::class,'update'])->name('brand.update')->middleware('auth');
Route::get('/brand/export', [BrandController::class,'export'])->name('brand.export')->middleware('auth');

Route::get('/sendunnamaitem', [SendunNamaItemController::class,'index'])->name('sendunnamaitem')->middleware('auth');
Route::get('/sendunnamaitem/create', [SendunNamaItemController::class,'create'])->name('sendunnamaitem.create')->middleware(['auth', 'role:administrator,staff']);
Route::post('/sendunnamaitem', [SendunNamaItemController::class,'store'])->name('sendunnamaitem.store')->middleware('auth');

Route::delete('/sendunnamaitem/{id}', [SendunNamaItemController::class,'destroy'])->name('sendunnamaitem.destroy')->middleware('auth');
Route::get('/sendunnamaitem/edit/{id}', [SendunNamaItemController::class,'edit'])->name('sendunnamaitem.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/sendunnamaitem/{id}', [SendunNamaItemController::class,'update'])->name('sendunnamaitem.update')->middleware('auth');
Route::get('/sendunnamaitem/export', [SendunNamaItemController::class,'export'])->name('sendunnamaitem.export')->middleware('auth');

Route::get('/tumtecnamaitem', [TumtecNamaItemController::class,'index'])->name('tumtecnamaitem')->middleware('auth');
Route::get('/tumtecnamaitem/create', [TumtecNamaItemController::class,'create'])->name('tumtecnamaitem.create')->middleware(['auth', 'role:administrator,staff']);
Route::post('/tumtecnamaitem', [TumtecNamaItemController::class,'store'])->name('tumtecnamaitem.store')->middleware('auth');

Route::delete('/tumtecnamaitem/{id}', [TumtecNamaItemController::class,'destroy'])->name('tumtecnamaitem.destroy')->middleware('auth');
Route::get('/tumtecnamaitem/edit/{id}', [TumtecNamaItemController::class,'edit'])->name('tumtecnamaitem.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/tumtecnamaitem/{id}', [TumtecNamaItemController::class,'update'])->name('tumtecnamaitem.update')->middleware('auth');
Route::get('/tumtecnamaitem/export', [TumtecNamaItemController::class,'export'])->name('tumtecnamaitem.export')->middleware('auth');

Route::get('/unittype', [TypeController::class,'index'])->name('type')->middleware('auth');
Route::get('/unittype/create', [TypeController::class,'create'])->name('type.create')->middleware('auth');
Route::post('/unittype', [TypeController::class,'store'])->name('type.store')->middleware('auth');

Route::delete('/unittype/{id}', [TypeController::class,'destroy'])->name('type.destroy')->middleware('auth');
Route::get('/unittype/edit/{id}', [TypeController::class,'edit'])->name('type.edit')->middleware('auth');
Route::put('/unittype/{id}', [TypeController::class,'update'])->name('type.update')->middleware('auth');
Route::get('/unittype/export', [TypeController::class,'export'])->name('type.export')->middleware('auth');

Route::get('/officer', [OfficerController::class,'index'])->name('officer')->middleware('auth');
Route::get('/officer/create', [OfficerController::class,'create'])->name('officer.create')->middleware('auth');
Route::post('/officer', [OfficerController::class,'store'])->name('officer.store')->middleware('auth');
Route::delete('/officer/{id}', [OfficerController::class,'destroy'])->name('officer.destroy')->middleware('auth');
Route::get('/officer/edit/{id}', [OfficerController::class,'edit'])->name('officer.edit')->middleware('auth');
Route::put('/officer/{id}', [OfficerController::class,'update'])->name('officer.update')->middleware('auth');
Route::get('/officer/export', [OfficerController::class,'export'])->name('officer.export')->middleware('auth');

Route::get('/position', [PositionController::class,'index'])->name('position')->middleware('auth');
Route::get('/position/create', [PositionController::class,'create'])->name('position.create')->middleware('auth');
Route::post('/position', [PositionController::class,'store'])->name('position.store')->middleware('auth');
Route::delete('/position/{id}', [PositionController::class,'destroy'])->name('position.destroy')->middleware('auth');
Route::get('/position/edit/{id}', [PositionController::class,'edit'])->name('position.edit')->middleware('auth');
Route::put('/position/{id}', [PositionController::class,'update'])->name('position.update')->middleware('auth');
Route::get('/position/export', [PositionController::class,'export'])->name('position.export')->middleware('auth');

Route::get('/repaircat', [RepairCategoryController::class,'index'])->name('repaircat')->middleware('auth');
Route::get('/repaircat/create', [RepairCategoryController::class,'create'])->name('repaircat.create')->middleware('auth');
Route::post('/repaircat', [RepairCategoryController::class,'store'])->name('repaircat.store')->middleware('auth');
Route::delete('/repaircat/{id}', [RepairCategoryController::class,'destroy'])->name('repaircat.destroy')->middleware('auth');
Route::get('/repaircat/edit/{id}', [RepairCategoryController::class,'edit'])->name('repaircat.edit')->middleware('auth');
Route::put('/repaircat/{id}', [RepairCategoryController::class,'update'])->name('repaircat.update')->middleware('auth');
Route::get('/repaircat/export', [RepairCategoryController::class,'export'])->name('repaircat.export')->middleware('auth');

Route::get('/repairstat', [RepairStatusController::class,'index'])->name('repairstat')->middleware('auth');
Route::get('/repairstat/create', [RepairStatusController::class,'create'])->name('repairstat.create')->middleware('auth');
Route::post('/repairstat', [RepairStatusController::class,'store'])->name('repairstat.store')->middleware('auth');
Route::delete('/repairstat/{id}', [RepairStatusController::class,'destroy'])->name('repairstat.destroy')->middleware('auth');
Route::get('/repairstat/edit/{id}', [RepairStatusController::class,'edit'])->name('repairstat.edit')->middleware('auth');
Route::put('/repairstat/{id}', [RepairStatusController::class,'update'])->name('repairstat.update')->middleware('auth');
Route::get('/repairstat/export', [RepairStatusController::class,'export'])->name('repairstat.export')->middleware('auth');

Route::get('/warrantystat', [WarrantyStatusController::class,'index'])->name('warrantystat')->middleware('auth');
Route::get('/warrantystat/create', [WarrantyStatusController::class,'create'])->name('warrantystat.create')->middleware('auth');
Route::post('/warrantystat', [WarrantyStatusController::class,'store'])->name('warrantystat.store')->middleware('auth');
Route::delete('/warrantystat/{id}', [WarrantyStatusController::class,'destroy'])->name('warrantystat.destroy')->middleware('auth');
Route::get('/warrantystat/edit/{id}', [WarrantyStatusController::class,'edit'])->name('warrantystat.edit')->middleware('auth');
Route::put('/warrantystat/{id}', [WarrantyStatusController::class,'update'])->name('warrantystat.update')->middleware('auth');
Route::get('/warrantystat/export', [WarrantyStatusController::class,'export'])->name('warrantystat.export')->middleware('auth');

Route::get('/wostat', [WorkOrderStatusController::class,'index'])->name('wostat')->middleware('auth');
Route::get('/wostat/create', [WorkOrderStatusController::class,'create'])->name('wostat.create')->middleware('auth');
Route::post('/wostat', [WorkOrderStatusController::class,'store'])->name('wostat.store')->middleware('auth');
Route::delete('/wostat/{id}', [WorkOrderStatusController::class,'destroy'])->name('wostat.destroy')->middleware('auth');
Route::get('/wostat/edit/{id}', [WorkOrderStatusController::class,'edit'])->name('wostat.edit')->middleware('auth');
Route::put('/wostat/{id}', [WorkOrderStatusController::class,'update'])->name('wostat.update')->middleware('auth');
Route::get('/wostat/export', [WorkOrderStatusController::class,'export'])->name('wostat.export')->middleware('auth');

Route::get('/part', [PartController::class,'index'])->name('part')->middleware('auth');
Route::get('/part/create', [PartController::class,'create'])->name('part.create')->middleware('auth');
Route::post('/part', [PartController::class,'store'])->name('part.store')->middleware('auth');
Route::delete('/part/{id}', [PartController::class,'destroy'])->name('part.destroy')->middleware('auth');
Route::get('/part/edit/{id}', [PartController::class,'edit'])->name('part.edit')->middleware('auth');
Route::put('/part/{id}', [PartController::class,'update'])->name('part.update')->middleware('auth');
Route::get('/part/export', [PartController::class,'export'])->name('part.export')->middleware('auth');

Route::get('/pdf/workorder/{id}',[ExportController::class, 'exportPdfWorkorder'])->name('pdf.workorder')->middleware('auth');
Route::get('pdf/receipt/{id}', [ExportController::class, 'exportReceipt'])->name('pdf.receipt')->middleware('auth');

Route::get('/product1', [Product1Controller::class,'index'])->name('product1')->middleware('auth');
Route::get('/product2', [Product2Controller::class,'index'])->name('product2')->middleware('auth');
Route::get('/product3', [Product3Controller::class,'index'])->name('product3')->middleware('auth');
Route::get('/product4', [Product4Controller::class,'index'])->name('product4')->middleware('auth');
Route::get('/product5', [Product5Controller::class,'index'])->name('product5')->middleware('auth');
Route::get('/product6', [Product6Controller::class,'index'])->name('product6')->middleware('auth');
Route::get('/product7', [Product7Controller::class,'index'])->name('product7')->middleware('auth');
Route::get('/product8', [Product8Controller::class,'index'])->name('product8')->middleware('auth');
Route::get('/product9', [Product9Controller::class,'index'])->name('product9')->middleware('auth');
Route::get('/product10', [Product10Controller::class,'index'])->name('product10')->middleware('auth');
Route::get('/product11', [Product11Controller::class,'index'])->name('product11')->middleware('auth');
Route::get('/product12', [Product12Controller::class,'index'])->name('product12')->middleware('auth');
Route::get('/product13', [Product13Controller::class,'index'])->name('product13')->middleware('auth');
Route::get('/product14', [Product14Controller::class,'index'])->name('product14')->middleware('auth');
Route::get('/product15', [Product15Controller::class,'index'])->name('product15')->middleware('auth');
Route::get('/product16', [Product16Controller::class,'index'])->name('product16')->middleware('auth');
Route::get('/product17', [Product17Controller::class,'index'])->name('product17')->middleware('auth');
Route::get('/product18', [Product18Controller::class,'index'])->name('product18')->middleware('auth');
Route::get('/product19', [Product19Controller::class,'index'])->name('product19')->middleware('auth');
Route::get('/product20', [Product20Controller::class,'index'])->name('product20')->middleware('auth');

Route::post('product1list', [Product1Controller::class,'productlist'])->name('product1list')->middleware('auth');
Route::post('product2list', [Product2Controller::class,'productlist'])->name('product2list')->middleware('auth');
Route::post('product3list', [Product3Controller::class,'productlist'])->name('product3list')->middleware('auth');
Route::post('product4list', [Product4Controller::class,'productlist'])->name('product4list')->middleware('auth');
Route::post('product5list', [Product5Controller::class,'productlist'])->name('product5list')->middleware('auth');
Route::post('product6list', [Product6Controller::class,'productlist'])->name('product6list')->middleware('auth');
Route::post('product7list', [Product7Controller::class,'productlist'])->name('product7list')->middleware('auth');
Route::post('product8list', [Product8Controller::class,'productlist'])->name('product8list')->middleware('auth');
Route::post('product9list', [Product9Controller::class,'productlist'])->name('product9list')->middleware('auth');
Route::post('product10list', [Product10Controller::class,'productlist'])->name('product10list')->middleware('auth');
Route::post('product11list', [Product11Controller::class,'productlist'])->name('product11list')->middleware('auth');
Route::post('product12list', [Product12Controller::class,'productlist'])->name('product12list')->middleware('auth');
Route::post('product13list', [Product13Controller::class,'productlist'])->name('product13list')->middleware('auth');
Route::post('product14list', [Product14Controller::class,'productlist'])->name('product14list')->middleware('auth');
Route::post('product15list', [Product15Controller::class,'productlist'])->name('product15list')->middleware('auth');
Route::post('product16list', [Product16Controller::class,'productlist'])->name('product16list')->middleware('auth');
Route::post('product17list', [Product17Controller::class,'productlist'])->name('product17list')->middleware('auth');
Route::post('product18list', [Product18Controller::class,'productlist'])->name('product18list')->middleware('auth');
Route::post('product19list', [Product19Controller::class,'productlist'])->name('product19list')->middleware('auth');
Route::post('product20list', [Product20Controller::class,'productlist'])->name('product20list')->middleware('auth');


Route::get('/product1/create', [Product1Controller::class,'create'])->name('product1.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct1', [Product1Controller::class,'productexport'])->name('exportproduct1')->middleware('auth');
Route::get('/product1/edit/{id}', [Product1Controller::class,'edit'])->name('product1.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product1/{id}', [Product1Controller::class,'update'])->name('product1.update')->middleware('auth');
Route::post('/product1', [Product1Controller::class,'store'])->name('product1.store')->middleware('auth');
Route::delete('/product1/{id}', [Product1Controller::class,'destroy'])->name('product1.destroy')->middleware('auth');

Route::get('/product2/create', [Product2Controller::class,'create'])->name('product2.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct2', [Product2Controller::class,'productexport'])->name('exportproduct2')->middleware('auth');
Route::get('/product2/edit/{id}', [Product2Controller::class,'edit'])->name('product2.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product2/{id}', [Product2Controller::class,'update'])->name('product2.update')->middleware('auth');
Route::post('/product2', [Product2Controller::class,'store'])->name('product2.store')->middleware('auth');
Route::delete('/product2/{id}', [Product2Controller::class,'destroy'])->name('product2.destroy')->middleware('auth');

Route::get('/product3/create', [Product3Controller::class,'create'])->name('product3.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct3', [Product3Controller::class,'productexport'])->name('exportproduct3')->middleware('auth');
Route::get('/product3/edit/{id}', [Product3Controller::class,'edit'])->name('product3.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product3/{id}', [Product3Controller::class,'update'])->name('product3.update')->middleware('auth');
Route::post('/product3', [Product3Controller::class,'store'])->name('product3.store')->middleware('auth');
Route::delete('/product3/{id}', [Product3Controller::class,'destroy'])->name('product3.destroy')->middleware('auth');

Route::get('/product4/create', [Product4Controller::class,'create'])->name('product4.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct4', [Product4Controller::class,'productexport'])->name('exportproduct4')->middleware('auth');
Route::get('/product4/edit/{id}', [Product4Controller::class,'edit'])->name('product4.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product4/{id}', [Product4Controller::class,'update'])->name('product4.update')->middleware('auth');
Route::post('/product4', [Product4Controller::class,'store'])->name('product4.store')->middleware('auth');
Route::delete('/product4/{id}', [Product4Controller::class,'destroy'])->name('product4.destroy')->middleware('auth');

Route::get('/product5/create', [Product5Controller::class,'create'])->name('product5.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct5', [Product5Controller::class,'productexport'])->name('exportproduct5')->middleware('auth');
Route::get('/product5/edit/{id}', [Product5Controller::class,'edit'])->name('product5.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product5/{id}', [Product5Controller::class,'update'])->name('product5.update')->middleware('auth');
Route::post('/product5', [Product5Controller::class,'store'])->name('product5.store')->middleware('auth');
Route::delete('/product5/{id}', [Product5Controller::class,'destroy'])->name('product5.destroy')->middleware('auth');

Route::get('/product6/create', [Product6Controller::class,'create'])->name('product6.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct6', [Product6Controller::class,'productexport'])->name('exportproduct6')->middleware('auth');
Route::get('/product6/edit/{id}', [Product6Controller::class,'edit'])->name('product6.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product6/{id}', [Product6Controller::class,'update'])->name('product6.update')->middleware('auth');
Route::post('/product6', [Product6Controller::class,'store'])->name('product6.store')->middleware('auth');
Route::delete('/product6/{id}', [Product6Controller::class,'destroy'])->name('product6.destroy')->middleware('auth');

Route::get('/product7/create', [Product7Controller::class,'create'])->name('product7.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct7', [Product7Controller::class,'productexport'])->name('exportproduct7')->middleware('auth');
Route::get('/product7/edit/{id}', [Product7Controller::class,'edit'])->name('product7.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product7/{id}', [Product7Controller::class,'update'])->name('product7.update')->middleware('auth');
Route::post('/product7', [Product7Controller::class,'store'])->name('product7.store')->middleware('auth');
Route::delete('/product7/{id}', [Product7Controller::class,'destroy'])->name('product7.destroy')->middleware('auth');

Route::get('/product8/create', [Product8Controller::class,'create'])->name('product8.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct8', [Product8Controller::class,'productexport'])->name('exportproduct8')->middleware('auth');
Route::get('/product8/edit/{id}', [Product8Controller::class,'edit'])->name('product8.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product8/{id}', [Product8Controller::class,'update'])->name('product8.update')->middleware('auth');
Route::post('/product8', [Product8Controller::class,'store'])->name('product8.store')->middleware('auth');
Route::delete('/product8/{id}', [Product8Controller::class,'destroy'])->name('product8.destroy')->middleware('auth');

Route::get('/product9/create', [Product9Controller::class,'create'])->name('product9.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct9', [Product9Controller::class,'productexport'])->name('exportproduct9')->middleware('auth');
Route::get('/product9/edit/{id}', [Product9Controller::class,'edit'])->name('product9.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product9/{id}', [Product9Controller::class,'update'])->name('product9.update')->middleware('auth');
Route::post('/product9', [Product9Controller::class,'store'])->name('product9.store')->middleware('auth');
Route::delete('/product9/{id}', [Product9Controller::class,'destroy'])->name('product9.destroy')->middleware('auth');

Route::get('/product10/create', [Product10Controller::class,'create'])->name('product10.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct10', [Product10Controller::class,'productexport'])->name('exportproduct10')->middleware('auth');
Route::get('/product10/edit/{id}', [Product10Controller::class,'edit'])->name('product10.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product10/{id}', [Product10Controller::class,'update'])->name('product10.update')->middleware('auth');
Route::post('/product10', [Product10Controller::class,'store'])->name('product10.store')->middleware('auth');
Route::delete('/product10/{id}', [Product10Controller::class,'destroy'])->name('product10.destroy')->middleware('auth');

Route::get('/product11/create', [Product11Controller::class,'create'])->name('product11.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct11', [Product11Controller::class,'productexport'])->name('exportproduct11')->middleware('auth');
Route::get('/product11/edit/{id}', [Product11Controller::class,'edit'])->name('product11.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product11/{id}', [Product11Controller::class,'update'])->name('product11.update')->middleware('auth');
Route::post('/product11', [Product11Controller::class,'store'])->name('product11.store')->middleware('auth');
Route::delete('/product11/{id}', [Product11Controller::class,'destroy'])->name('product11.destroy')->middleware('auth');

Route::get('/product12/create', [Product12Controller::class,'create'])->name('product12.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct12', [Product12Controller::class,'productexport'])->name('exportproduct12')->middleware('auth');
Route::get('/product12/edit/{id}', [Product12Controller::class,'edit'])->name('product12.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product12/{id}', [Product12Controller::class,'update'])->name('product12.update')->middleware('auth');
Route::post('/product12', [Product12Controller::class,'store'])->name('product12.store')->middleware('auth');
Route::delete('/product12/{id}', [Product12Controller::class,'destroy'])->name('product12.destroy')->middleware('auth');

Route::get('/product13/create', [Product13Controller::class,'create'])->name('product13.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct13', [Product13Controller::class,'productexport'])->name('exportproduct13')->middleware('auth');
Route::get('/product13/edit/{id}', [Product13Controller::class,'edit'])->name('product13.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product13/{id}', [Product13Controller::class,'update'])->name('product13.update')->middleware('auth');
Route::post('/product13', [Product13Controller::class,'store'])->name('product13.store')->middleware('auth');
Route::delete('/product13/{id}', [Product13Controller::class,'destroy'])->name('product13.destroy')->middleware('auth');

Route::get('/product14/create', [Product14Controller::class,'create'])->name('product14.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct14', [Product14Controller::class,'productexport'])->name('exportproduct14')->middleware('auth');
Route::get('/product14/edit/{id}', [Product14Controller::class,'edit'])->name('product14.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product14/{id}', [Product14Controller::class,'update'])->name('product14.update')->middleware('auth');
Route::post('/product14', [Product14Controller::class,'store'])->name('product14.store')->middleware('auth');
Route::delete('/product14/{id}', [Product14Controller::class,'destroy'])->name('product14.destroy')->middleware('auth');

Route::get('/product15/create', [Product15Controller::class,'create'])->name('product15.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct15', [Product15Controller::class,'productexport'])->name('exportproduct15')->middleware('auth');
Route::get('/product15/edit/{id}', [Product15Controller::class,'edit'])->name('product15.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product15/{id}', [Product15Controller::class,'update'])->name('product15.update')->middleware('auth');
Route::post('/product15', [Product15Controller::class,'store'])->name('product15.store')->middleware('auth');
Route::delete('/product15/{id}', [Product15Controller::class,'destroy'])->name('product15.destroy')->middleware('auth');

Route::get('/product16/create', [Product16Controller::class,'create'])->name('product16.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct16', [Product16Controller::class,'productexport'])->name('exportproduct16')->middleware('auth');
Route::get('/product16/edit/{id}', [Product16Controller::class,'edit'])->name('product16.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product16/{id}', [Product16Controller::class,'update'])->name('product16.update')->middleware('auth');
Route::post('/product16', [Product16Controller::class,'store'])->name('product16.store')->middleware('auth');
Route::delete('/product16/{id}', [Product16Controller::class,'destroy'])->name('product16.destroy')->middleware('auth');

Route::get('/product17/create', [Product17Controller::class,'create'])->name('product17.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct17', [Product17Controller::class,'productexport'])->name('exportproduct17')->middleware('auth');
Route::get('/product17/edit/{id}', [Product17Controller::class,'edit'])->name('product17.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product17/{id}', [Product17Controller::class,'update'])->name('product17.update')->middleware('auth');
Route::post('/product17', [Product17Controller::class,'store'])->name('product17.store')->middleware('auth');
Route::delete('/product17/{id}', [Product17Controller::class,'destroy'])->name('product17.destroy')->middleware('auth');

Route::get('/product18/create', [Product18Controller::class,'create'])->name('product18.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct18', [Product18Controller::class,'productexport'])->name('exportproduct18')->middleware('auth');
Route::get('/product18/edit/{id}', [Product18Controller::class,'edit'])->name('product18.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product18/{id}', [Product18Controller::class,'update'])->name('product18.update')->middleware('auth');
Route::post('/product18', [Product18Controller::class,'store'])->name('product18.store')->middleware('auth');
Route::delete('/product18/{id}', [Product18Controller::class,'destroy'])->name('product18.destroy')->middleware('auth');

Route::get('/product19/create', [Product19Controller::class,'create'])->name('product19.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct19', [Product19Controller::class,'productexport'])->name('exportproduct19')->middleware('auth');
Route::get('/product19/edit/{id}', [Product19Controller::class,'edit'])->name('product19.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product19/{id}', [Product19Controller::class,'update'])->name('product19.update')->middleware('auth');
Route::post('/product19', [Product19Controller::class,'store'])->name('product19.store')->middleware('auth');
Route::delete('/product19/{id}', [Product19Controller::class,'destroy'])->name('product19.destroy')->middleware('auth');

Route::get('/product20/create', [Product20Controller::class,'create'])->name('product20.create')->middleware(['auth', 'role:administrator,staff']);
Route::get('/exportproduct20', [Product20Controller::class,'productexport'])->name('exportproduct20')->middleware('auth');
Route::get('/product20/edit/{id}', [Product20Controller::class,'edit'])->name('product20.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/product20/{id}', [Product20Controller::class,'update'])->name('product20.update')->middleware('auth');
Route::post('/product20', [Product20Controller::class,'store'])->name('product20.store')->middleware('auth');
Route::delete('/product20/{id}', [Product20Controller::class,'destroy'])->name('product20.destroy')->middleware('auth');

Route::get('/repairprint', [RepairStatusRepairController::class,'repairprint'])->name('repairprint')->middleware('auth');

Route::get('/repairstatusreport', [RepairStatusRepairController::class,'index'])->name('repairstatusreport')->middleware('auth');
Route::post('repairstatusreportlist', [RepairStatusRepairController::class,'repairstatusreportlist'])->name('repairstatusreportlist')->middleware('auth');
Route::post('sendrepairstatusemail',[RepairStatusRepairController::class,'sendrepairstatusemail'])->name('sendrepairstatusemail')->middleware('auth');


Route::get('/loanbook', [LoanbookController::class,'index'])->name('loanbook')->middleware('auth');
Route::get('/loanbook/create', [LoanbookController::class,'create'])->name('loanbook.create')->middleware(['auth', 'role:administrator,staff']);
Route::post('/loanbook', [LoanbookController::class,'store'])->name('loanbook.store')->middleware('auth');
Route::get('/loanbook/edit/{id}', [LoanbookController::class,'edit'])->name('loanbook.edit')->middleware(['auth', 'role:administrator,staff']);
Route::delete('/loanbook/{id}', [LoanbookController::class,'destroy'])->name('loanbook.destroy')->middleware('auth');
Route::put('/loanbook/{id}', [LoanbookController::class,'update'])->name('loanbook.update')->middleware('auth');
Route::get('/loanbook/export', [LoanbookController::class,'export'])->name('loanbook.export')->middleware('auth');
Route::post('loanbooklist', [LoanbookController::class,'loanbooklist'])->name('loanbooklist')->middleware('auth');
Route::post('updateloanbookstatus',[LoanbookController::class,'updateloanbookstatus'])->name('updateloanbookstatus')->middleware('auth');
Route::get('/cariproductloan', [LoanbookController::class,'loadData'])->name('cariproductloan')->middleware('auth');

Route::post('/getproductinformation',[LoanbookController::class,'getproductinformation'])->name('getproductinformation')->middleware('auth');
Route::post('getproductinformationdetail',[LoanbookController::class,'getproductinformationdetail'])->name('getproductinformationdetail')->middleware('auth');


Route::get('/loandata', [LoandataController::class,'index'])->name('braloandatand')->middleware('auth');
Route::get('/loandata/create', [LoandataController::class,'create'])->name('loandata.create')->middleware(['auth', 'role:administrator,staff']);
Route::post('/loandata', [LoandataController::class,'store'])->name('loandata.store')->middleware('auth');
Route::get('/exportloandata', [LoandataController::class,'exportloandata'])->name('exportloandata')->middleware('auth');

Route::delete('/loandata/{id}', [LoandataController::class,'destroy'])->name('loandata.destroy')->middleware('auth');
Route::get('/loandata/edit/{id}', [LoandataController::class,'edit'])->name('loandata.edit')->middleware(['auth', 'role:administrator,staff']);
Route::put('/loandata/{id}', [LoandataController::class,'update'])->name('loandata.update')->middleware('auth');
Route::get('/braloandatand/export', [LoandataController::class,'export'])->name('loandata.export')->middleware('auth');
Route::post('loandatalist', [LoandataController::class,'loandatalist'])->name('loandatalist')->middleware('auth');

Route::get('/loanstatusreport', [LoanStatusReportController::class,'index'])->name('loanstatusreport')->middleware('auth');
Route::post('loanstatusreportlist', [LoanStatusReportController::class,'loanstatusreportlist'])->name('loanstatusreportlist')->middleware('auth');
Route::post('sendloanstatusemail',[LoanStatusReportController::class,'sendloanstatusemail'])->name('sendloanstatusemail')->middleware('auth');

Route::get('/helpdesk', [HelpdeskController::class,'index'])->name('helpdesk');
Route::post('/helpdesk', [HelpdeskController::class,'customerservice'])->name('helpdesk.customerservice');
Route::post('/helpdesk3', [HelpdeskController::class,'warranty'])->name('helpdesk.warranty');
Route::post('/helpdesk2', [HelpdeskController::class,'service'])->name('helpdesk.service');
Route::get('/caricompany', [HelpdeskController::class,'caricompany'])->name('caricompany');

Route::get('/helpdeskgcaptcha', [HelpdeskGcaptchaController::class,'index'])->name('helpdeskgcaptcha');
Route::post('/helpdeskgcaptcha', [HelpdeskGcaptchaController::class,'warrantygcaptcha'])->name('helpdesk.warrantygcaptcha');
Route::post('/helpdesk2gcaptcha', [HelpdeskGcaptchaController::class,'servicegcaptcha'])->name('helpdesk.servicegcaptcha');
Route::get('/caricompanygcaptcha', [HelpdeskGcaptchaController::class,'caricompanygcaptcha'])->name('caricompanygcaptcha');

//Route::get('reload-captcha', 'HelpdeskController@reloadCaptcha');
Route::get('/reload-captcha', [HelpdeskController::class,'reloadCaptcha'])->name('reload-captcha');
Route::get('/reload-captcha-service', [HelpdeskController::class,'reloadCaptchaService'])->name('reload-captcha-service');

// User Management & Access Log - Only Administrator
Route::middleware(['auth', 'role:administrator'])->group(function () {
    Route::get('/user-access-log', [UserAccessLogController::class, 'index'])->name('user_access_logs');
    Route::post('/user-access-log/data', [UserAccessLogController::class, 'loadData'])->name('user_access_logs.data');
    Route::get('/user-management', [UserManagementController::class, 'index'])->name('user-management');
    Route::post('/user-management/data', [UserManagementController::class, 'loadData'])->name('user-management.data');
    Route::get('/user-management/create', [UserManagementController::class, 'create'])->name('user-management.create');
    Route::post('/user-management', [UserManagementController::class, 'store'])->name('user-management.store');
    Route::get('/user-management/{id}/edit', [UserManagementController::class, 'edit'])->name('user-management.edit');
    Route::put('/user-management/{id}', [UserManagementController::class, 'update'])->name('user-management.update');
    Route::delete('/user-management/{id}', [UserManagementController::class, 'destroy'])->name('user-management.destroy');
});

/*
Route::get('/checkbook/create', [CheckbookController::class,'create'])->name('checkbook.create')->middleware(['auth', 'role:administrator,staff']);
Route::post('/checkbook', [CheckbookController::class,'store'])->name('checkbook.store')->middleware('auth');
Route::get('/checkbook/edit/{id}', [CheckbookController::class,'edit'])->name('checkbook.edit')->middleware(['auth', 'role:administrator,staff']);
Route::delete('/checkbook/{id}', [CheckbookController::class,'destroy'])->name('checkbook.destroy')->middleware('auth');
Route::put('/checkbook/{id}', [CheckbookController::class,'update'])->name('checkbook.update')->middleware('auth');
Route::get('/checkbook/export', [CheckbookController::class,'export'])->name('checkbook.export')->middleware('auth');
Route::post('updatecheckbookwostatus',[CheckbookController::class,'updatecheckbookwostatus'])->name('updatecheckbookwostatus')->middleware('auth');
Route::post('updatecheckbookwsstatus',[CheckbookController::class,'updatecheckbookwsstatus'])->name('updatecheckbookwsstatus')->middleware('auth');
Route::post('updatecheckbookrepairstatus',[CheckbookController::class,'updatecheckbookrepairstatus'])->name('updatecheckbookrepairstatus')->middleware('auth');
Route::post('users', [CheckbookController::class, 'update1'])->name('users.update');
Route::get('/cariproduct', [CheckbookController::class,'loadData'])->name('cariproduct')->middleware('auth');
*/
