(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.Libs = factory());
}(this, function () {
    var leftPosition = 270;
    let Libs = {};
    /**
     * check empty, null, undefined string
     * @param {*} str 
     * @returns boolean
     */
    Libs.isBlank = function (str) {
        if (typeof str === undefined || str == null || Libs.safeTrim(str) === "") {
            return true;
        }
        return false;
    }
    Libs.encodeURL = function (result) {
        var encodeString = encodeURI(result);
        encodeString = encodeString.replace('!', '%21');
        encodeString = encodeString.replace('#', '%23');
        encodeString = encodeString.replace('$', '%24');
        encodeString = encodeString.replace(/&/g, '%26');
        encodeString = encodeString.replace('(', '%28');
        encodeString = encodeString.replace(')', '%29');
        encodeString = encodeString.replace('?', '%3F');
        encodeString = encodeString.replace('?', '%3F');
        encodeString = encodeString.replace(/\+/g, '%2B');
        encodeString = encodeString.replace(/\"/g, '%22');
        encodeString = encodeString.replace(/\'/g, '%27');
        return encodeString;
    };
    Libs.safeTrim = function (str) {
        try {
            return (typeof str === 'string') ? str.trim() : str.toString();
        } catch (e) {
            return "";
        }
    };
    Libs.decodeHTMLEntities = function (text) {
        var entities = [
            ['amp', '&'],
            ['apos', '\''],
            ['#x27', '\''],
            ['#x2F', '/'],
            ['#39', '\''],
            ['#47', '/'],
            ['lt', '<'],
            ['gt', '>'],
            ['nbsp', ' '],
            ['quot', '"']
        ];
        for (var i = 0, max = entities.length; i < max; ++i)
            text = text.replace(new RegExp('&' + entities[i][0] + ';', 'g'), entities[i][1]);

        return text;
    }
    /**
     * @param {*} formid 
     * @returns string params
     */
    Libs.getParamString = function (formid) {
        if (Libs.isBlank(formid)) return "";
        var frm = document.getElementById(formid);
        if (Libs.isBlank(frm)) return "";
        var param = "";
        for (var i = 0; i < frm.length; i++) {
            var element = frm.elements[i];
            if (element.tagName.toLowerCase() == "input"
                || element.tagName.toLowerCase() == "select"
                || element.tagName.toLowerCase() == "textarea") {
                if (frm.elements[i].type.toLowerCase() == "checkbox"
                    || frm.elements[i].type.toLowerCase() == "radio") {
                    if (frm.elements[i].checked) {
                        if (param == "")
                            param = frm.elements[i].name + "="
                                + Libs.encodeURL(frm.elements[i].value);
                        else
                            param += "&" + frm.elements[i].name + "="
                                + Libs.encodeURL(frm.elements[i].value);
                    }
                } else if (element.type.toLowerCase() != "file") {
                    if (param == "")
                        param = frm.elements[i].name + "="
                            + Libs.encodeURL(frm.elements[i].value);
                    else
                        param += "&" + frm.elements[i].name + "="
                            + Libs.encodeURL(frm.elements[i].value);
                }
            }
        }
        return param;
    };
    Libs.getCookie = function (name) {
        var cookieArray = document.cookie.split(';');
        for (var i = 0; i < cookieArray.length; i++) {
            var cookiePair = cookieArray[i].split('=');
            var cookieName = cookiePair[0].trim();
            if (cookieName === name) {
                return decodeURIComponent(cookiePair[1]);
            }
        }
        return null;
    }
    Libs.setCookie = function (name, value, hours) {
        if (Libs.getCookie(name) !== null) {
            Libs.removeCookie(name);
        }
        var expires = "";
        if (hours) {
            var date = new Date();
            date.setTime(date.getTime() + (hours * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }
    Libs.removeCookie = function (cookieName) {
        document.cookie = `${cookieName}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
    }
    Libs.spMenuToggle = function (isFixed = false) {
        var selector = jQuery('.navbar-toggler'),
            sidebar = jQuery('#header nav'),
            menu = jQuery('.navbar-menu')
        header = jQuery('#header');
        if (!selector.length || !sidebar.length) return;
        selector.on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (!jQuery('.menu-backdrop').length) {
                sidebar.append('<div class="menu-backdrop">&nbsp;</div>');
            }
            if (isFixed && header.length > 0) {
                header.removeClass("fixed");
            }
            menu.animate({
                left: 0,
            }, "linear", function () {
                jQuery('.menu-backdrop').on('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    menu.animate({
                        left: -leftPosition,
                    }, "linear");
                    jQuery('.menu-backdrop').remove();
                    if (isFixed && header.length > 0) {
                        header.addClass("fixed");
                    }
                });
            });
        });
    }
    Libs.scrollTop = function () {
        var page_top = $('.btn-scroll-top');
        if (!page_top.length) return;
        page_top.hide();
        $(window).scroll(function () {
            if ($(this).scrollTop() > 200) {
                page_top.fadeIn();
            } else {
                page_top.fadeOut();
            }
            page_top.off('click').on('click', function () {
                $('html, body').animate({ scrollTop: 0 }, 1000);
            });
        });
    }
    /**
    * Set height item group
    *
    * @param string str
    * @return string
    */
    Libs.setContentHeight = function (options) {
        var opts = jQuery.extend({
            elem: null,
            isInnerHeight: true,
            rowNumber: 3,
            breakLine: 768,
            minBreakLine: 549,
            totalCol: 100
        }, options);
        Libs.setContentHeightByRow(opts);
        jQuery(window).resize(function () {
            Libs.setContentHeightByRow(opts);
        });
    }
    Libs.setContentHeightByRow = function (opts) {
        if (!opts.elem) return;
        var newItem = [];
        var childItem = [];
        var rowIndex = 0;
        var rowItemClass = 'row-item';
        var screenW = window.innerWidth;
        if (screenW <= opts.minBreakLine) {
            jQuery(opts.elem).css({ 'height': 'auto' });
            return;
        }
        var rowNumber = opts.rowNumber;
        if (screenW <= opts.breakLine) {
            rowNumber = 2;
        }
        for (var i = 0; i < opts.totalCol; i++) {
            var className = rowItemClass + i;
            if (jQuery('.' + className).length <= 0) {
                break;
            }
            jQuery('body').find('.' + className).removeClass(className);
        }
        jQuery(opts.elem).each(function (index, item) {
            if (index > 0 && index % rowNumber == 0) {
                newItem.push(childItem);
                childItem = [];
                rowIndex++;
            }
            jQuery(item).addClass(rowItemClass + rowIndex);
            childItem.push(rowIndex);
        });
        newItem.push(childItem);
        if (newItem.length > 0) {
            for (var i = 0; i < newItem.length; i++) {
                var currentClassName = '.' + rowItemClass + i;
                jQuery(currentClassName).css({ 'height': 'auto' });
                var maxH = Libs.getMaxHeightElement(currentClassName, opts.isInnerHeight);
                jQuery(currentClassName).css({ 'height': maxH });
            }
        }
    }
    Libs.getMaxHeightElement = function (ele, isInnerHeight) {
        var arrH = [];
        jQuery(ele).each(function () {
            var itemH = parseInt(jQuery(this).height());
            if (isInnerHeight) {
                itemH = parseInt(jQuery(this).innerHeight());
            }
            arrH.push(itemH);
        });
        return Math.max.apply(Math, arrH);
    }
    Libs.showLoading = function () {
        var loadingHtml = '<div class="loading" style="position: fixed; z-index: 9999999; top: 0; bottom: 0; left: 0; right: 0;">'
            + '<div style="position: absolute; left: 50%; top: 50%; margin-left: -30px; margin-top: -30px;border: 5px solid #f2f2f2; border-radius: 50%;border-top: 5px solid #191b48;width: 60px;height: 60px;-webkit-animation: spin 1s linear infinite;animation: spin 1s linear infinite;"></div>'
            + '<style>@-webkit-keyframes spin {0% { -webkit-transform: rotate(0deg); }100% { -webkit-transform: rotate(360deg); }}@keyframes spin {0% { transform: rotate(0deg); }100% { transform: rotate(360deg);}}</style></div>';
        jQuery('body').append(loadingHtml);
    };
    Libs.removeLoading = function () {
        if (jQuery('.loading').length > 0) {
            jQuery('.loading').remove();
        }
    };
    Libs.getQueryParam = function (param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }
    Libs.scrollBottomToShowContent = function (elem, fnCalback, offset, footerSelector) {
        var lastScrollTop = 0, st = 0;
        offset = offset || 10;

        // Lấy chiều cao footer nếu có
        var footerHeight = 0;
        if (footerSelector && jQuery(footerSelector).length > 0) {
            footerHeight = jQuery(footerSelector).outerHeight();
        }

        if (Libs.isBlank(elem) || jQuery(elem).length <= 0) {
            jQuery(window).on("scroll", function (e) {
                st = $(window).scrollTop();
                if (st < lastScrollTop) return;
                lastScrollTop = st;

                var scrollHeight = jQuery(document).height() - footerHeight; // trừ footer
                var scrollPosition = jQuery(window).height() + st;

                if ((scrollHeight - scrollPosition) <= offset) {
                    if (typeof fnCalback === 'function') fnCalback();
                }
            });
        } else {
            jQuery(elem).on('scroll', function () {
                st = $(this).scrollTop();
                if (st < lastScrollTop) return;
                lastScrollTop = st;

                var scrollHeight = $(this)[0].scrollHeight - footerHeight;
                var scrollPosition = $(this).scrollTop() + $(this).innerHeight();

                if (scrollPosition >= scrollHeight - offset) {
                    if (typeof fnCalback === 'function') fnCalback();
                }
            });
        }
    };
    Libs.formatMoney = function (amount, currency = 'VND') {
        if (isNaN(amount)) amount = 0;
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency }).format(amount);
    };
    Libs.formatDate = function (input, format = 'dd/mm/yyyy', inputFormat = 'dd/mm/yyyy') {
        let dateObj;
        if (typeof input === 'string') {
            let day, month, year;
            switch (inputFormat.toLowerCase()) {
                case 'dd-mm-yyyy':
                case 'dd/mm/yyyy':
                    [day, month, year] = input.split(/[-/]/).map(Number);
                    break;
                case 'mm-dd-yyyy':
                case 'mm/dd/yyyy':
                    [month, day, year] = input.split(/[-/]/).map(Number);
                    break;
                case 'yyyy-mm-dd':
                case 'yyyy/mm/dd':
                    [year, month, day] = input.split(/[-/]/).map(Number);
                    break;
                default:
                    throw new Error('Unsupported input format: ' + inputFormat);
            }
            dateObj = new Date(year, month - 1, day);
        } else if (input instanceof Date) {
            dateObj = input;
        } else {
            throw new Error('Invalid date input');
        }

        const dayStr = String(dateObj.getDate()).padStart(2, '0');
        const monthStr = String(dateObj.getMonth() + 1).padStart(2, '0');
        const yearStr = dateObj.getFullYear();

        // Lấy dấu phân cách từ format
        const separatorMatch = format.match(/[^a-z]/i);
        const separator = separatorMatch ? separatorMatch[0] : '/';

        // Tạo output theo format
        switch (format.toLowerCase()) {
            case 'dd/mm/yyyy':
            case 'dd-mm-yyyy':
                return `${dayStr}${separator}${monthStr}${separator}${yearStr}`;
            case 'mm/dd/yyyy':
            case 'mm-dd-yyyy':
                return `${monthStr}${separator}${dayStr}${separator}${yearStr}`;
            case 'yyyy/mm/dd':
            case 'yyyy-mm-dd':
                return `${yearStr}${separator}${monthStr}${separator}${dayStr}`;
            default:
                throw new Error('Unsupported output format: ' + format);
        }
    };
    Libs.showLoading = function () {
        $(".loader.js-preloader").css("display", "flex");
    };
    Libs.hideLoading = function () {
        $(".loader.js-preloader").css("display", "none");
    };
    Libs.bindHideErrorOnInput = function (formSelector) {
        $(formSelector).find('input, textarea, select')
            .on('input change', function () {
                const value = $(this).val()?.trim();
                if (value) {
                    $(this).siblings('.error').stop(true, true).slideUp(300);
                }
            });
    };
    Libs.showErrorText = function (ele, msg = 'Vui lòng nhập trường này.') {
        ele.siblings('.error').text(msg).slideDown(300);
    };
    Libs.reIndexTable = function (tableId) {
        $(tableId + ' tbody tr').each(function (i) {
            $(this).find('.col-index').text(i + 1);
        });
    };
    return Libs;
}))


