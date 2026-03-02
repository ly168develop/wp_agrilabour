(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.swal = factory());
}(this, function () {
    'use strict';
    let swal = {
        showErrorMessage: function (message, redirectUrl = null) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: message,
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed && redirectUrl) {
                    window.location.href = redirectUrl;
                }
            });
            return;
        },
        showSuccessMessage: function (message, redirectUrl = null) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: message,
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed && redirectUrl) {
                    window.location.href = redirectUrl;
                }
            });
            return;
        }
    }

    var self = swal;

    jQuery(document).ready(function ($) {
        
    });

    return self;
}));
