(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.main = factory());
}(this, function () {
    'use strict';
    let varGlobal = {
        recruitmentPage: '',

    }
    let main = {
        recruitmentInitURL: function (url) {
            varGlobal.recruitmentPage = url;
        },
        setContentHeight: function () {
            // News
            Libs.setContentHeight({
                elem: '.front-page .news .news__item .news__title',
                rowNumber: 4
            });
            Libs.setContentHeight({
                elem: '.front-page .news .news__item .news__excerpt',
                rowNumber: 4
            });
            Libs.setContentHeight({
                elem: '.template-single-page .news .news__item .news__title',
                rowNumber: 3
            });
            Libs.setContentHeight({
                elem: '.template-single-page .news .news__item .news__excerpt',
                rowNumber: 3
            });

            // Featured
            Libs.setContentHeight({
                elem: '.front-page .featured .featured__item .featured__title',
                rowNumber: 4
            });
            Libs.setContentHeight({
                elem: '.front-page .featured .featured__item .featured__content',
                rowNumber: 4
            });
            Libs.setContentHeight({
                elem: '.template-single-page .featured .featured__item .featured__title',
                rowNumber: 3
            });
            Libs.setContentHeight({
                elem: '.template-single-page .featured .featured__item .featured__content',
                rowNumber: 3
            });
            // How it works
            Libs.setContentHeight({
                elem: '.work .work__item .work__content',
                rowNumber: 3
            });
        },
        toggleMenuMobile: function () {
            $('.nav-menu').toggleClass('active');
            $('.nav-mobile-menu-overlay').toggleClass('active');
            return false;
        },
        toggleSubMenuMobile: function () {
            $(document).on('click', '.menu-caret', function (e) {
                e.preventDefault();

                const $li = $(this).closest('li');
                const $submenu = $li.children('.sub-menu');

                $submenu.toggleClass('active');
                $li.toggleClass('is-open');
            });
            return false;
        },
        scrollToTop: function () {
            $('html, body').animate(
                { scrollTop: 0 },
                700,
                'swing'
            );
        },
        initAOS: function () {
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 120
            });
        },
        initSwiper: function () {
            var testimonialSwiper = new Swiper(".testimonial__swiper", {
                loop: true,
                speed: 600,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                }
            });
            var testimonialSwiper = new Swiper(".categories__job_swiper", {
                loop: true,
                speed: 600,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },
                slidesPerView: 5,
                spaceBetween: 10,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
            });
            var brandsSwiper = new Swiper(".brands__swiper", {
                loop: true,
                speed: 3000,
                autoplay: {
                    delay: 0,
                    disableOnInteraction: false,
                },
                slidesPerView: 2,
                spaceBetween: 24,
                breakpoints: {
                    640: {
                        slidesPerView: 3,
                    },
                    768: {
                        slidesPerView: 4,
                    },
                    1024: {
                        slidesPerView: 5,
                    },
                    1280: {
                        slidesPerView: 6,
                    },
                },
            });

            var officeSwiper = new Swiper(".office__swiper", {
                loop: true,
                slidesPerView: 4,
                spaceBetween: 10,
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 1,
                    },
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 4,
                    },
                },
            });

            var jobSwiper = new Swiper(".job__swiper", {
                loop: true,
                slidesPerView: 4,
                spaceBetween: 20,
                breakpoints: {
                    640: {
                        slidesPerView: 1,
                    },
                    768: {
                        slidesPerView: 2,
                    },
                    1024: {
                        slidesPerView: 3,
                    },
                    1280: {
                        slidesPerView: 4,
                    },
                },
            });
        }

    }

    var self = main;

    jQuery(document).ready(function ($) {
        self.initAOS();
        self.initSwiper();
        self.setContentHeight();
        self.toggleSubMenuMobile();

        $(window).on('scroll', function () {
            if ($(this).scrollTop() > 300) {
                $("#scroll-top").addClass('active');
            } else {
                $("#scroll-top").removeClass('active');
            }
        });

        $('#scroll-top').on('click', function (e) {
            e.preventDefault();
            self.scrollToTop();
        });

        $("#toggle_mobile_menu, #close_mobile_menu").on('click', function () {
            self.toggleMenuMobile();
        });

        const $form = $('#create-job-form');
        const $btn = $('#btn-create-job');
        const $btnText = $btn.find('.btn-text');
        const $btnLoading = $btn.find('.btn-loading');
        const $message = $('#form-message');

        $form.on('submit', function (e) {
            e.preventDefault();

            // Tránh spam click
            if ($btn.prop('disabled')) return;

            // UI loading
            $btn.prop('disabled', true);
            $btnText.addClass('d-none');
            $btnLoading.removeClass('d-none');
            $message.addClass('d-none').removeClass('alert-success alert-danger');

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                success: function () {
                    $message
                        .removeClass('d-none')
                        .addClass('alert alert-success')
                        .text('Tạo job thành công 🎉');

                    $form[0].reset();
                },
                error: function () {
                    $message
                        .removeClass('d-none')
                        .addClass('alert alert-danger')
                        .text('Có lỗi xảy ra, vui lòng thử lại.');
                },
                complete: function () {
                    // Trả lại trạng thái nút
                    $btn.prop('disabled', false);
                    $btnText.removeClass('d-none');
                    $btnLoading.addClass('d-none');
                }
            });
        });

        $('.btn-filter-job').on('click', function () {
            const params = [];

            // Job Category
            const jobCategoryIds = $('input[name="job_category[]"]:checked')
                .map(function () {
                    return this.value;
                })
                .get();

            if (jobCategoryIds.length) {
                params.push(`catids=${jobCategoryIds.join(',')}`);
            }

            // Job Type
            const jobTypeIds = $('input[name="job_type[]"]:checked')
                .map(function () {
                    return this.value;
                })
                .get();

            if (jobTypeIds.length) {
                params.push(`typeids=${jobTypeIds.join(',')}`);
            }

            // Job Location
            const jobLocationIds = $('input[name="job_location[]"]:checked')
                .map(function () {
                    return this.value;
                })
                .get();

            if (jobLocationIds.length) {
                params.push(`locids=${jobLocationIds.join(',')}`);
            }

            const keyword = $("input[name='search']").val().trim();

            if (keyword.length) {
                const slugKeyword = keyword
                    .toLowerCase()
                    .replace(/\s+/g, '-')
                    .replace(/[^\w\-]+/g, '');

                params.push(`search=${slugKeyword}`);
            }

            // Redirect
            const queryString = params.join('&');
            // const currentURL = window.location.pathname;
            const currentURL = varGlobal.recruitmentPage;

            window.location.href = queryString
                ? `${currentURL}?${queryString}`
                : currentURL;
        });

        $('.ckeditor').each(function () {
            let textarea = this;

            ClassicEditor
                .create(textarea, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic',
                        'bulletedList', 'numberedList',
                        '|',
                        'link',
                        'blockQuote',
                        '|',
                        'undo', 'redo'
                    ],
                })
                .then(editor => {
                    $(textarea).data('ckeditorInstance', editor);
                })
                .catch(error => {
                    console.error(error);
                });
        });

        const flash = document.querySelector(".wp-flash");
        if (!flash) return;
        requestAnimationFrame(() => {
            flash.classList.add("show");
        });
        setTimeout(() => {
            flash.classList.remove("show");
            flash.classList.add("hide");

            setTimeout(() => {
                flash.remove();
            }, 500);

        }, 3000);
    });

    return self;
}));
