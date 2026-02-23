(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.application = factory());
}(this, function () {
    'use strict';
    let varGlobal = {
        applicationId: 0,
        applicationUrl: '',
    }
    let application = {
        init: function (application_id, application_url) {
            varGlobal.applicationId = application_id;
            varGlobal.applicationUrl = application_url;
        },
        deleteApplication: function (application_id, is_reload_page) {
            Swal.fire({
                title: "Are you sure?",
                text: "This item will be permanently deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Yes, delete it",
                cancelButtonText: "Cancel"
            }).then((result) => {
                if (!result.isConfirmed) return;

                const url = ajaxUrl + 'delete_the_application';
                const params = "&id=" + application_id;
                Ajax.post(url, '', params).success(function (res) {
                    if (is_reload_page === 1) {
                        swal.showSuccessMessage(res.mess, varGlobal.applicationUrl);
                    } else {
                        swal.showSuccessMessage(res.mess);
                        $("tr.application-id-" + application_id).remove();
                        Libs.reIndexTable('#list-applications');
                    }
                }).error(function (status, err) {
                    swal.showErrorMessage(err);
                });
            });
        },
        updateStatusApplication: function (value) {
            const statuses = ['applied', 'reviewing', 'interview', 'rejected', 'hired'];
            if (statuses.includes(value)) {
                const url = ajaxUrl + 'update_status_application';
                const params = "&id=" + varGlobal.applicationId + "&status=" + value;
                Ajax.post(url, '', params).success(function (res) {
                    swal.showSuccessMessage(res.mess);
                }).error(function (status, err) {
                    swal.showErrorMessage(err);
                });
            }
        }
    }

    var self = application;

    jQuery(document).ready(function ($) {
        $(".btn_delete_application").on('click', function (e) {
            e.preventDefault();
            const application_id = Number($(this).data('id'));
            const is_reload_page = Number($(this).data('reload'));
            self.deleteApplication(application_id, is_reload_page);
        });
        $("#application_status").on('change', function () {
            const value = $(this).val();
            self.updateStatusApplication(value);
        });
    });

    return self;
}));
