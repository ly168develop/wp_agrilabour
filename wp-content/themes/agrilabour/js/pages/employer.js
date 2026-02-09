(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.employer = factory());
}(this, function () {
    'use strict';
    let varGlobal = {

    }
    let employer = {
        updateUserData: function () {
            const formData = $("#form_update_infor_user").serialize();
            const url = ajaxUrl + 'update_infor_user';

            Ajax.post(url, '', formData)
                .success(function (res) {
                    Swal.fire("Success!", res.mess, "success");
                })
                .error(function (status, err) {
                    Swal.fire("Error!", err, "error");
                });

        }
    }

    var self = employer;

    jQuery(document).ready(function ($) {
        $("#btn_update_infor_user").on('click', function (e) {
            e.preventDefault();
            self.updateUserData();
        });

    });

    return self;
}));
