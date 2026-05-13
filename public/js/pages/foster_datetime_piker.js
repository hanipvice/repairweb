'use strict';
$(document).ready(function () {
    var today = new Date();
        var dd = today.getDate();
        var mm = today.getMonth()+1; //January is 0!
        var yyyy = today.getFullYear();
        if (dd < 10) 
            dd='0'+dd
        if (mm < 10) 
            mm='0'+mm
        today = dd+'-'+mm+'-'+yyyy;

    // Date picker
    $('#PurchaseDate').datepicker({
        format: 'dd-mm-yyyy',
        todayHighlight: true,
        autoclose: true,
        orientation:"bottom"
    }).on('changeDate', function(e) {
        // Revalidate the date field
        $('#ToolRegistrationForm').bootstrapValidator('updateStatus', 'PurchaseDate', 'NOT_VALIDATED')
        .bootstrapValidator('validateField', 'PurchaseDate');
    });

    $('#LicenseDate').datepicker({
        format: 'dd-mm-yyyy',
        todayHighlight: true,
        autoclose: true,
        orientation:"bottom"
    }).on('changeDate', function(e) {
        // Revalidate the date field
        $('#ToolRegistrationForm').bootstrapValidator('updateStatus', 'LicenseDate', 'NOT_VALIDATED')
        .bootstrapValidator('validateField', 'LicenseDate');
    });

    $('#WarrantyDate').datepicker({
        format: 'dd-mm-yyyy',
        todayHighlight: true,
        autoclose: true,
        orientation:"bottom"
    }).on('changeDate', function(e) {
        // Revalidate the date field
        $('#ToolRegistrationForm').bootstrapValidator('updateStatus', 'WarrantyDate', 'NOT_VALIDATED')
        .bootstrapValidator('validateField', 'WarrantyDate');
    });

    $('#DeliveryDate').datepicker({
        format: 'dd-mm-yyyy', 
        todayHighlight: true,
        autoclose: true,
        orientation:"bottom"
    }).on('changeDate', function(e) {
        // Revalidate the date field
        $('#ToolRegistrationForm').bootstrapValidator('updateStatus', 'DeliveryDate', 'NOT_VALIDATED')
        .bootstrapValidator('validateField', 'DeliveryDate');
    });
    
    $('#CalibrationDate').datepicker({
        format: 'dd-mm-yyyy',
        startDate: today,
        todayHighlight: true,
        autoclose: true,
        orientation:"bottom"
    }).on('changeDate Show', function(e) {
        // Revalidate the date field
       // $('#ToolRegistrationForm').bootstrapValidator('updateStatus', 'CalibrationDate', 'NOT_VALIDATED')
       // .bootstrapValidator('validateField', 'CalibrationDate');
    });
    

    $('#BatteryLifeDate').datepicker({
        format: 'dd-mm-yyyy',
        startDate: today,
        todayHighlight: true,
        autoclose: true,
        orientation:"bottom"
    }).on('changeDate Show', function(e) {
        // Revalidate the date field
        $('#ToolRegistrationForm').bootstrapValidator('updateStatus', 'BatteryLifeDate', 'NOT_VALIDATED')
        .bootstrapValidator('validateField', 'BatteryLifeDate');
    });

});