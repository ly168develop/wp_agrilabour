(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.main = factory());
}(this, function () {
    'use strict';
    let varGlobal = {

    }
    let main = {
        setContentHeight: function () {
            // News
            Libs.setContentHeight({
                elem: '.news .news__item .news__title',
                rowNumber: 3
            });
            Libs.setContentHeight({
                elem: '.news .news__item .news__excerpt',
                rowNumber: 3
            });
            
            // Featured
            Libs.setContentHeight({
                elem: '.featured .featured__item .featured__title',
                rowNumber: 4
            });
            Libs.setContentHeight({
                elem: '.featured .featured__item .featured__content',
                rowNumber: 4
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
    });

    return self;
}));
