(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.swal = factory());
}(this, function () {
    'use strict';
    let varGlobal = {

    }
    let swal = {
        confirmDelete: function (options) {
            const {
                action,
                id,
                nonce,
                url,
                title = "Are you sure?",
                text = "This item will be permanently deleted.",
                reload = true,
                onSuccess = null
            } = options;

            Swal.fire({
                title: title,
                text: text,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Yes, delete it",
                cancelButtonText: "Cancel"
            }).then((result) => {

                if (!result.isConfirmed) return;

                Swal.fire({
                    title: "Deleting...",
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                const formData = new FormData();
                formData.append("action", action);
                formData.append("id", id);
                formData.append("nonce", nonce);

                fetch(url, {
                    method: "POST",
                    body: formData
                }).then(res => res.text()).then(() => {
                    Swal.fire({
                        icon: "success",
                        title: "Deleted!",
                        timer: 1200,
                        showConfirmButton: false
                    }).then(() => {
                        if (reload) {
                            location.reload();
                        }
                        if (typeof onSuccess === "function") {
                            onSuccess();
                        }
                    });
                }).catch(() => {
                    Swal.fire("Error", "Something went wrong", "error");
                });

            });
        },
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
