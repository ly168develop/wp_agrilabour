(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.Ajax = factory());
}(this, function () {
    'use strict';
    var Ajax = {};
    var AjaxConfig = {
        initialize: function (url, formid, params, type, isLoading, isUpload) {
            var deferred = $.Deferred();
            var promise = deferred.promise();

            promise.success = function (fn) {
                promise.then(fn);
                return promise;
            };

            promise.error = function (fn) {
                promise.then(null, function (status, err) {
                    fn(status, err);
                });
                return promise;
            };

            // ===== Build data =====
            var data;
            var ajaxOptions = {
                url: url,
                type: type,
                dataType: "json"
            };

            if (isUpload) {
                var form = document.getElementById(formid);
                data = new FormData(form);

                if (params) {
                    params.split('&').forEach(function (item) {
                        var pair = item.split('=');
                        data.append(pair[0], pair[1]);
                    });
                }

                ajaxOptions.data = data;
                ajaxOptions.processData = false;
                ajaxOptions.contentType = false;

            } else {
                data = Libs.getParamString(formid);

                if (!Libs.isBlank(params)) {
                    data += (data ? '&' : '') + params;
                }

                ajaxOptions.data = data;
                ajaxOptions.headers = {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                };
            }

            // ===== Loading =====
            if (Libs.isBlank(isLoading) || isLoading) {
                isLoading = true;
                $('body').append(AjaxConfig.showLoading());
            }

            // ===== Call ajax =====
            $.ajax({
                ...ajaxOptions,
                success: function (res) {
                    if (isLoading) AjaxConfig.removeLoading();

                    if (res && res.status === false) {
                        deferred.reject(400, res.mess || 'An unexpected error occurred. Please try again.');
                        return;
                    }

                    deferred.resolve(res);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    if (isLoading) AjaxConfig.removeLoading();
                    deferred.reject(jqXHR.status, errorThrown);
                }
            });

            return promise;
        },
        showLoading: function () {
            var loadingHtml = '<div class="show-loading" style="position: fixed; z-index: 9999999; top: 0; bottom: 0; left: 0; right: 0;background-color: #c1c1c1;opacity: 0.5;">'
                + '<div style="position: absolute; left: 50%; top: 50%; margin-left: -30px; margin-top: -30px;border: 5px solid #f3f3f3; border-radius: 50%;border-top: 5px solid #64c8cb;width: 60px;height: 60px;-webkit-animation: spin 1s linear infinite;animation: spin 1s linear infinite;"></div>'
                + '<style>@-webkit-keyframes spin {0% { -webkit-transform: rotate(0deg); }100% { -webkit-transform: rotate(360deg); }}@keyframes spin {0% { transform: rotate(0deg); }100% { transform: rotate(360deg);}}</style></div>';
            $('body').append(loadingHtml);
        },
        removeLoading: function () {
            if ($('.show-loading').length > 0) {
                $('.show-loading').remove();
            }
        },
        showErrorMessage: function (code) {
            var msgErr = AjaxConfig.getErrorMessage(code);
            if (Libs.isBlank(msgErr)) return;
            console.log(msgErr);
            var html = '<div class="notification-error">';
            html += '<p>';
            html += msgErr;
            html += '<a class="close-notification-error fa fa-times">&nbsp;</a>';
            html += '</p>'
            html += '</div>';
            if (!$('.notification-error').length) {
                $('body').prepend(html);
                $('.notification-error').css({
                    position: 'fixed',
                    left: 0,
                    right: 0,
                    top: 0,
                    zIndex: 999999,
                    background: '#fff',
                    borderBottom: '1px solid #ddd',
                    textAlign: 'center',
                    padding: '15px'
                });
                $('.notification-error').find('p').css({
                    color: '#ff0000',
                    paddingRight: '50px'
                });
                $('.notification-error').find('a').css({
                    position: 'absolute',
                    right: 0,
                    top: 0,
                    bottom: 0,
                    width: '40px',
                    textAlign: 'center',
                    display: 'flex',
                    alignItems: 'center',
                    color: '#ff0000'
                });
            }
            if ($('.close-notification-error').length) {
                $('.close-notification-error').on('click', function () {
                    if ($('.notification-error').length) {
                        $('.notification-error').remove();
                    }
                });
            }
            setTimeout(function () {
                if ($('.notification-error').length) {
                    $('.notification-error').remove();
                }
            }, 5000);
        },
        getErrorMessage: function (code) {
            var msg = "";
            switch (code) {
                case 201:
                    msg = "Request is accepted but the process is incomplete.";
                    break;
                case 203:
                    msg = "Non-authoritative Information";
                    break;
                case 204:
                    msg = "No Content: No response from server.";
                    break;
                case 205:
                    msg = "Reset Content: Your request is processed successfully but no response from server. In contrast to 204 No Content Response, it requires clients to reset the document view. ";
                    break;
                case 206:
                    msg = "Partial Content: Server returned an incomplete result due to internet connection or an error occurred while downloading.";
                    break;
                case 404:
                    msg = "Page not found";
                    break;
                case 419:
                    msg = "Sorry, your session has expired. Please refresh and try again";
                    break;
                case 500:
                    msg = "HTTP Version Not Supported";
                    break;
                case 501:
                    msg = "Not Implemented";
                    break;
                case 502:
                    msg = "Bad Gateway";
                    break;
                case 503:
                    msg = "Service Unavailable";
                    break;
                case 504:
                    msg = "Gateway Timeout";
                    break;
                case 505:
                    msg = "HTTP Version Not Supported";
                    break;
                default: msg = code;
                    break;
            }
            return msg;
        },
    };
    Ajax.get = function (url, formid, params) {
        return AjaxConfig.initialize(url, formid, params, "GET");
    }
    Ajax.post = function (url, formid, params) {
        return AjaxConfig.initialize(url, formid, params, "POST");
    }
    Ajax.put = function (url, formid, params) {
        return AjaxConfig.initialize(url, formid, params, "PUT");
    }
    Ajax.patch = function (url, formid, params) {
        return AjaxConfig.initialize(url, formid, params, "PATCH");
    }
    Ajax.delete = function (url, formid, params) {
        return AjaxConfig.initialize(url, formid, params, "DELETE");
    }
    Ajax.postMultipart = function (url, formid, params) {
        return AjaxConfig.initialize(url, formid, params, "POST", true, true);
    };

    return Ajax;
}));