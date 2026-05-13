'use strict';
$(document).ready(function() {
    $("#menu-toggle").on("click", function() {
        setTimeout(function() {
            search_placemap.refresh();
        }, 500);
    });
    // ==========basic map=============
    var $gmap = $(".gmap");
    $gmap.css("height", "600px");
    // =============basic map=============
    
    // ============================================adv maps js=============================
    // var map1;  -6.9141582,107.6138867
    // =====================search place====================    
    var search_placemap = new GMaps({
        div: '#map1',
        lat: -6.1455831,
        lng: 106.8941517,
        zoom: 10
    });

   // search_placemap.addMarkers(markers);
    
    //===========get data using ajax ======//
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')   }
    });
     //var global marker
    var fostermarkers = [];
    var fostermarker;
    showmarker();

    function infoCallback(infowindow, marker) {
        return function() { infowindow.open(search_placemap, marker); };
     }

    function showmarker(){
    $.ajax({
        url:'currentmapdata',
        "type": "POST",
        "data":{ tglawal:$('#tglawal').val(), tglakhir : $('#tglakhir').val(), idstatusfilter:$('#idstatusfilter').val(), idcompanyfilter:$('#idcompanyfilter').val()},
        // "data":{ tglawal:tglawal, tglakhir : tglakhir, idstatusfilter:idstatusfilter},
        /*
         "data": function(d) {
             d.tglawal = $('#tglawal').val();
             d.tglakhir = $('#tglakhir').val();
             d.idstatusfilter = $('#idstatusfilter').val();
         },
         */
        "dataType": "json",
        success:function(data){
            $.each(data, function(key, val){
                var konten = '<div>'+val.idInOutTool+'</div> ';
                var contentString = '<div>'+
                '<h5 id="firstHeading" class="firstHeading">Foster Task:</h5>'+
                '<div id="bodyContent">'+
                '<p><b>Task id </b>' +val.idInOutTool+
                 '<br>Tool:'+val.QRCode+
                '<br>Task status:'+val.Status+
                '<br>'+val.CreatedDate+'</p>'+
                //'<a data-toggle="modal" data-href="#large" data-target-id='+val.idTask+' href="#large"> <i class="fa fa-eye text-success"></i></a>'+
                '</div>'+
                '</div>';
                //alert(val.Latitude);
                var koord = new google.maps.LatLng(val.Latitude, val.Longitude);
                var icontool = "./img/fostertool.png";
                          
                var infowindow = new google.maps.InfoWindow({
                     // content: '<strong>IDTask:'+val.idTask+'</strong>'
                     content: contentString,
                     position: koord
                  });

                fostermarker = new google.maps.Marker({
                    position: koord,
                    icon: icontool,
                    //animation: google.maps.Animation.BOUNCE,
                });

                /*
                fostermarker.addListener('mouseover', function() {
                   infowindow.open(search_placemap, fostermarker);
                });
                */
                fostermarker.addListener('mouseover',infoCallback(infowindow, fostermarker));

                fostermarker.addListener('mouseout', function() {
                    infowindow.close();
                });

                fostermarker.addListener('click', function() {
                    //alert('klik');
                     showdetaildata(val.idInOutTool);
                });

                search_placemap.addMarker(fostermarker);
			    fostermarkers.push(fostermarker);
            })
        }
    });
}
    function clearmaps(){
        while(fostermarkers.length) { fostermarkers.pop().setMap(null); }
    }

    $('#filter').on("click",function(){
        //alert('klik');
        clearmaps();
        showmarker();
        $('#editable_table').DataTable().ajax.reload();
   });
 
});


