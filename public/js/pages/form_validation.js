'use strict';
$(document).ready(function() {
    $('#popup-validation').validationEngine();
    //Admire.formValidation();
    $(".error_color").append('<br/>');
    $(".form_val_popup_dp1").datepicker({
        todayHighlight: true,
        format: 'yyyy-mm-dd',
        autoclose: true
    });
    $(".form_val_popup_dp2").datepicker({
        todayHighlight: true,
        format: 'yyyy-mm-dd',
        autoclose: true
    });
    $('.form_val_popup_dp3').datepicker({
        todayHighlight: true,
        format: 'yyyy-mm-dd',
        autoclose: true
    }).on("changeDate", function() {
        $('#form_block_validator').bootstrapValidator('revalidateField', 'date_inline');
    });
    $('.form_val_popup_dp4').datepicker({
        todayHighlight: true,
        format: 'yyyy-mm-dd',
        autoclose: true
    }).on("changeDate", function() {
        $('#form_inline_validator').bootstrapValidator('revalidateField', 'birthday');
    });
    $(':contains(* Invalid email address)').remove('.formErrorContent');
    $('#form_block_validator').bootstrapValidator({
        fields: {
            customer_name: {
                validators: {
                    notEmpty: {
                        message: 'Pilih Type'
                    }
                }
            },
            product_id: {
                validators: {
                    notEmpty: {
                        message: 'Pilih Severity'
                    }
                }
            },
            idUser: {
                validators: {
                    notEmpty: {
                        message: 'Pilih User'
                    }
                }
            },
            idStatus: {
                validators: {
                    notEmpty: {
                        message: 'Pilih Company'
                    }
                }
            },
            idCompany: {
                validators: {
                    notEmpty: {
                        message: 'Pilih Company'
                    }
                }
            },
            Title: {
                validators: {
                    notEmpty: {
                        message: 'Isi Title'
                    }
                }
            },
            Description: {
                validators: {
                    notEmpty: {
                        message: 'Isi Description'
                    }
                }
            },
            LocationAddress: {
                validators: {
                    notEmpty: {
                        message: 'Isi Location Address'
                    }
                }
            },
            Notes: {
                validators: {
                    notEmpty: {
                        message: 'Isi Notes'
                    }
                }
            },
            TicketNumber: {
                validators: {
                    notEmpty: {
                        message: 'Isi TicketNumber'
                    }
                }
            },
            CableOwner: {
                validators: {
                    notEmpty: {
                        message: 'Isi CableOwner'
                    }
                }
            },
            PICOwnerName: {
                validators: {
                    notEmpty: {
                        message: 'Isi PICOwnerName'
                    }
                }
            },
            Username: {
                validators: {
                    notEmpty: {
                        message: 'Isi Username'
                    }
                }
            },
            Firstname: {
                validators: {
                    notEmpty: {
                        message: 'Isi Firstname'
                    }
                }
            },
            Lastname: {
                validators: {
                    notEmpty: {
                        message: 'Isi Lastname'
                    }
                }
            },
            JobTitle: {
                validators: {
                    notEmpty: {
                        message: 'Isi JobTitle'
                    }
                }
            },
            Department: {
                validators: {
                    notEmpty: {
                        message: 'Isi Department'
                    }
                }
            },
            Division: {
                validators: {
                    notEmpty: {
                        message: 'Isi Division'
                    }
                }
            },
            EmployeeID: {
                validators: {
                    notEmpty: {
                        message: 'Isi EmployeeID'
                    }
                }
            },
            Email2: {
                validators: {
                    regexp: {
                        regexp: /^\S+@\S{1,}\.\S{1,}$/,
                        message: 'Isi dengan alamat email yang benar'
                    },
                    notEmpty: {
                        message: 'Isi Email'
                    }
                }
            },
            Password2: {
                validators: {
                    notEmpty: {
                        message: 'Isi Password'
                    }
                }
            },
            idRole: {
                validators: {
                    notEmpty: {
                        message: 'Isi Role'
                    }
                }
            },
            Confirmpassword2: {
                validators: {
                    notEmpty: {
                        message: 'Isi Password Kembali'
                    },
                    identical: {
                        field: 'Password2',
                        message: 'Isi Password yang sama dengan isian diatas'
                    }
                }
            },
            date_inline: {
                validators: {
                    notEmpty: {
                        message: 'Date is required and can not be empty'
                    }
                }
            },
            Url2: {
                validators: {
                    notEmpty: {
                        message: 'Enter valid url.'
                    }
                }
            },
            NumberOfSplice: {
                validators: {
                    notEmpty: {
                        message: 'Isi NumberOfSplice'
                    },
                    regexp: {
                        regexp: /^\d+$/,
                        message: 'Isi dengan angka'
                    }
                }
            },
            PICOwnerMobile: {
                validators: {
                    notEmpty: {
                        message: 'Isi PICOwnerMobile'
                    },
                    regexp: {
                        regexp: /^\d+$/,
                        message: 'Isi dengan angka'
                    }
                }
            },
            Mobile: {
                validators: {
                    notEmpty: {
                        message: 'Isi Mobile'
                    },
                    regexp: {
                        regexp: /^\d+$/,
                        message: 'Isi dengan angka'
                    }
                }
            },
            Range: {
                validators: {
                    notEmpty: {
                        message: 'Enter digits between 5 to 16.'
                    },
                    between: {
                        min: 5,
                        max: 16,
                        message: 'Please enter a value between 5 and 16.'
                    },
                    regexp: {
                        regexp: /^\d+$/,
                        message: 'The value is not an integer'
                    }
                }
            },
            activate: {
                validators: {
                    notEmpty: {
                        message: 'You have to accept the terms and conditions'
                    }
                }
            }
        }
    });
    $('#form_inline_validator').bootstrapValidator({
        framework: 'bootstrap',
        fields: {
            Name3: {
                validators: {
                    notEmpty: {
                        message: 'Enter your name'
                    }
                }
            },
            Email3: {
                validators: {
                    notEmpty: {
                        message: 'The email address is required'
                    },
                    regexp: {
                        regexp: /^\S+@\S{1,}\.\S{1,}$/,
                        message: 'The input is not a valid email address.'
                    }
                }
            },
            Password3: {
                validators: {
                    notEmpty: {
                        message: 'Please provide a password'
                    }
                }
            },
            Confirmpassword3: {
                validators: {
                    notEmpty: {
                        message: 'The confirm password is required and can\'t be empty.'
                    },
                    identical: {
                        field: 'Password3',
                        message: 'Please enter the same password as above'
                    }
                }
            },

            Url3: {
                validators: {
                    notEmpty: {
                        message: 'Enter valid url.'
                    }
                }
            },
            Minsize3: {
                validators: {
                    notEmpty: {
                        message: 'Enter min 3 characters.'
                    },
                    regexp: {
                        regexp: /^\S.{2,}$/,
                        message: 'Please enter at least 3 characters and should not start with space.'
                    }
                }
            },
            Maxsize3: {
                validators: {
                    notEmpty: {
                        message: 'Enter max 6 characters'
                    },
                    regexp: {
                        regexp: /^\S.{0,5}$/,
                        message: 'Should not be more than 6 characters and should not start with space.'
                    }
                }
            },

            MinNum: {
                validators: {
                    notEmpty: {
                        message: 'Enter the minimum number 3.'
                    },
                    greaterThan: {
                        value: 3,
                        message: 'Please enter a value greater than or equal to 3.'
                    },
                    regexp: {
                        regexp: /^\d+$/,
                        message: 'The value is not an integer'
                    }
                }
            },
            maxNum: {
                validators: {
                    notEmpty: {
                        message: 'Enter maximum number 16.'
                    },
                    lessThan: {
                        value: 16,
                        message: 'Please enter a value less than or equal to 16.'
                    },
                    regexp: {
                        regexp: /^\d+$/,
                        message: 'The value is not an integer'
                    }

                }
            },
            birthday: {
                validators: {
                    notEmpty: {
                        message: 'Date is required and can not be empty'
                    }
                }
            }
        }
    });
});
