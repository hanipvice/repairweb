<?php
    use App\Models\AllProduct;
    use App\Models\Product1;
    use App\Models\Product2;
    use App\Models\Product3;
    use App\Models\Product4;
    use App\Models\Product5;
    use App\Models\Product6;
    use App\Models\Product7;
    use App\Models\Product8;
    use App\Models\Product9;
    use App\Models\Product10;
    use App\Models\Product11;
    use App\Models\Product12;
    use App\Models\Product13;
    use App\Models\Product14;
    use App\Models\Product15;
    use App\Models\Product16;
    use App\Models\Product17;
    use App\Models\Product18;
    use App\Models\Product19;
    use App\Models\Product20;
    use App\Models\SendunNamaItem;
    use App\Models\TumtecNamaItem;
    
   /**
   * Write code on Method
   *
   * @return response()
   */
  function getProductInfo($id)
  {
    $allproduct=AllProduct::withTrashed()->find($id);
    //dd($allproduct->idbrand);
    if ($allproduct->idbrand == 1)
    {   
        $product=Product1::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.'
MERK: '.$product->MERK.'
NAMA ITEM: '.$product->{"NAMA ITEM"}.'
Serial Number: '.$product->{"Serial Number"}.'
PID: '.$product->PID.'
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 2)
    {   
        $product=Product2::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery: '.$product->Battery.' 
Fiber Cleaver FC-10: '.$product->{"Fiber Cleaver FC-10"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 3)
    {   
        $product=Product3::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery BU-15: '.$product->{"Battery BU-15"}.' 
Fiber Cleaver FC-5S: '.$product->{"Fiber Cleaver FC-5S"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 4)
    {   
        $product=Product4::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery BU-16: '.$product->{"Battery BU-16"}.' 
Fiber Cleaver FC-6S: '.$product->{"Fiber Cleaver FC-6S"}.' 
QR Code: '.$product->{"QR Code"}.''. 
//SOC Holder: '.$product->{"SOC Holder"}.' 
//FHS-SOC: '.$product->{"FHS-SOC"}.' 
'PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 5)
    {   
        $product=Product5::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery BU-16: '.$product->{"Battery BU-16"}.' 
Fiber Cleaver FC-6RS: '.$product->{"Fiber Cleaver FC-6RS"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 6)
    {   
        $product=Product6::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery BU-11: '.$product->{"Battery BU-11"}.' 
Fiber Cleaver FC-6S: '.$product->{"Fiber Cleaver FC-6S"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }
    
    if ($allproduct->idbrand == 7)
    {   
        $product=Product7::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery BU-11: '.$product->{"Battery BU-11"}.' 
Fiber Cleaver FC-6S: '.$product->{"Fiber Cleaver FC-6S"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 8)
    {   
        $product=Product8::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Dynamic Range: '.$product->{"Dynamic Range"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 9)
    {   
        $product=Product9::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Module: '.$product->Module.' 
Serial Number: '.$product->{"Serial Number"}.' 
SN Module: '.$product->{"SN Module"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 10)
    {   
        $product=Product10::find($allproduct->idproduct);
        $textinfo = 'Type: '.$product->Type.' 
Rate: '.$product->Rate.' 
Wavelenght: '.$product->Wavelenght.'
Vendor: '.$product->Vendor.'
SN: '.$product->SN.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'
Box: '.$product->Box.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 11)
    {   
        $product=Product11::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.'
Module: '.$product->Module.'  
SN Module / Switch (OSU): '.$product->{"SN Module / Switch (OSU)"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 12)
    {   
        $product=Product12::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.'
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 13)
    {   
        $product=Product13::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Module: '.$product->Module.' 
Serial Number: '.$product->{"Serial Number"}.' 
Adapter: '.$product->Adapter.'
Battery: '.$product->Battery.'
Module TEM: '.$product->{"Module TEM"}.'
Antena GPS TAOGLAS: '.$product->{"Antena GPS TAOGLAS"}.'
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 14)
    {   
        $product=Product14::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.'
MERK: '.$product->MERK.'
NAMA ITEM: '.$product->{"NAMA ITEM"}.'
Serial Number: '.$product->{"Serial Number"}.'
PID: '.$product->PID.'
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 15)
    {   
        $product=Product15::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
Module: '.$product->Module.' 
Adapter: '.$product->Adapter.'
Battery: '.$product->Battery.'
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 16)
    {   
        $product=Product16::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
Module Cap: '.$product->{"Module Cap"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 17)
    {   
        $product=Product17::find($allproduct->idproduct);
        $textinfo = 'MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 18)
    {   
        $product=Product18::find($allproduct->idproduct);
        $namaItem=SendunNamaItem::find($product->nama_item_id);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$namaItem->nama_item.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery: '.$product->Battery.' 
Fiber Cleaver FC-10: '.$product->{"Fiber Cleaver FC-10"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
    
        return $textinfo;
    }

    if ($allproduct->idbrand == 19)
    {   
        $product=Product19::find($allproduct->idproduct);
        $namaItem=TumtecNamaItem::find($product->nama_item_id);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$namaItem->nama_item.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery: '.$product->Battery.' 
Fiber Cleaver FC-10: '.$product->{"Fiber Cleaver FC-10"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
    
        return $textinfo;
    }

    if ($allproduct->idbrand == 20)
    {   
        $product=Product20::find($allproduct->idproduct);
        $textinfo = 'Incoming Date: '.$product->{"Incoming Date"}.' 
MERK: '.$product->MERK.' 
NAMA ITEM: '.$product->{"NAMA ITEM"}.' 
Serial Number: '.$product->{"Serial Number"}.' 
AC Adapter: '.$product->{"AC Adapter"}.' 
Battery BU-17: '.$product->{"Battery BU-17"}.' 
Fiber Cleaver FC-7LS: '.$product->{"Fiber Cleaver FC-7LS"}.' 
QR Code: '.$product->{"QR Code"}.' 
PID: '.$product->PID.' 
Delivery Date: '.$product->{"Delivery Date"}.'
Warranty Date: '.$product->{"Warranty Date"}.'
MITRA: '.$product->MITRA.'';
        
        return $textinfo;
    }

    return $allproduct;
  }

  function getProductInfoDetail($id, $type_unit)
  {
    //dd($type_unit);
    $textinfo = '<b style="left:10px; position: sticky;">Product Information</b><br>';
    if ( $type_unit <> "")
    {
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Type: '.$type_unit.'</l><br>';
    }
    
    //$textinfo = '<b style="left:10px; position: sticky;">Product Information</b><br>
    //    <l style="left:10px; position: sticky;">Type: '.$type_unit.'</l><br>';
    $allproduct=AllProduct::withTrashed()->find($id);
    //dd($allproduct->idbrand);
    if ($allproduct->idbrand == 1)
    {   
        $product=Product1::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'.
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'.
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 2)
    {   
        $product=Product2::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery: '.$product->Battery.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-10: '.$product->{"Fiber Cleaver FC-10"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 3)
    {   
        $product=Product3::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery BU-15: '.$product->{"Battery BU-15"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-5S: '.$product->{"Fiber Cleaver FC-5S"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 4)
    {   
        $product=Product4::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery BU-16: '.$product->{"Battery BU-16"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-6S: '.$product->{"Fiber Cleaver FC-6S"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;"> QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        //<l style="left:10px; position: sticky;">SOC Holder: '.$product->{"SOC Holder"}.'</l><br> 
        //<l style="left:10px; position: sticky;">FHS-SOC: '.$product->{"FHS-SOC"}.'</l><br> 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 5)
    {   
        $product=Product5::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery BU-16: '.$product->{"Battery BU-16"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-6RS: '.$product->{"Fiber Cleaver FC-6RS"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 6)
    {   
        $product=Product6::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery BU-11: '.$product->{"Battery BU-11"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-6S: '.$product->{"Fiber Cleaver FC-6S"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }
    
    if ($allproduct->idbrand == 7)
    {   
        $product=Product7::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery BU-11: '.$product->{"Battery BU-11"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-6S: '.$product->{"Fiber Cleaver FC-6S"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 8)
    {   
        $product=Product8::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Dynamic Range: '.$product->{"Dynamic Range"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 9)
    {   
        $product=Product9::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Module: '.$product->Module.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">SN Module: '.$product->{"SN Module"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 10)
    {   
        $product=Product10::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Type: '.$product->Type.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Rate: '.$product->Rate.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Wavelenght: '.$product->Wavelenght.'</l><br>'.
        '<l style="left:10px; position: sticky;">Vendor: '.$product->Vendor.'</l><br>'.
        '<l style="left:10px; position: sticky;">SN: '.$product->SN.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>'.
        '<l style="left:10px; position: sticky;">Box: '.$product->Box.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 11)
    {   
        $product=Product11::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Module: '.$product->Module.'</l><br>'.  
        '<l style="left:10px; position: sticky;">SN Module / Switch (OSU): '.$product->{"SN Module / Switch (OSU)"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 12)
    {   
        $product=Product12::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 13)
    {   
        $product=Product13::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Module: '.$product->Module.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Adapter: '.$product->Adapter.'</l><br>'.
        '<l style="left:10px; position: sticky;">Battery: '.$product->Battery.'</l><br>'.
        '<l style="left:10px; position: sticky;">Module TEM: '.$product->{"Module TEM"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Antena GPS TAOGLAS: '.$product->{"Antena GPS TAOGLAS"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 14)
    {   
        $product=Product14::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'.
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'.
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 15)
    {   
        $product=Product15::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Module: '.$product->Module.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Adapter: '.$product->Adapter.'</l><br>'.
        '<l style="left:10px; position: sticky;">Battery: '.$product->Battery.'</l><br>'.
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 16)
    {   
        $product=Product16::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Module Cap: '.$product->{"Module Cap"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 17)
    {   
        $product=Product17::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 18)
    {   
        $product=Product18::find($allproduct->idproduct);
        $namaItem=SendunNamaItem::find($product->nama_item_id);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$namaItem->nama_item.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery: '.$product->Battery.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver: '.$product->{"Fiber Cleaver"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 19)
    {   
        $product=Product19::find($allproduct->idproduct);
        $namaItem=TumtecNamaItem::find($product->nama_item_id);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$namaItem->nama_item.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery: '.$product->Battery.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver: '.$product->{"Fiber Cleaver"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    if ($allproduct->idbrand == 20)
    {   
        $product=Product20::find($allproduct->idproduct);
        $textinfo = $textinfo.'<l style="left:10px; position: sticky;">Incoming Date: '.$product->{"Incoming Date"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">MERK: '.$product->MERK.'</l><br>'. 
        '<l style="left:10px; position: sticky;">NAMA ITEM: '.$product->{"NAMA ITEM"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Serial Number: '.$product->{"Serial Number"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">AC Adapter: '.$product->{"AC Adapter"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Battery BU-17: '.$product->{"Battery BU-17"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Fiber Cleaver FC-7LS: '.$product->{"Fiber Cleaver FC-7LS"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">QR Code: '.$product->{"QR Code"}.'</l><br>'. 
        '<l style="left:10px; position: sticky;">PID: '.$product->PID.'</l><br>'. 
        '<l style="left:10px; position: sticky;">Delivery Date: '.$product->{"Delivery Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">Warranty Date: '.$product->{"Warranty Date"}.'</l><br>'.
        '<l style="left:10px; position: sticky;">MITRA: '.$product->MITRA.'</l><br>';
        
        return $textinfo;
    }

    return $allproduct;
  }  
?>