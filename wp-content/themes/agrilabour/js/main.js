(function (global, factory) {
    typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
        typeof define === 'function' && define.amd ? define(factory) :
            (global = global || self, global.main = factory());
}(this, function () {
    'use strict';
    let varGlobal = {
        audioFile: null
    }
    let main = {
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
            var catJobsSwiper = new Swiper(".categories__job_swiper", {
                loop: true,
                speed: 600,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },
                centeredSlides: true,
                effect: "coverflow",
                coverflowEffect: {
                    rotate: 20,
                    stretch: -30,
                    depth: 120,
                    modifier: 1,
                    slideShadows: false,
                },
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
                    1280: {
                        slidesPerView: 5,
                    },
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
        },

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

        document.querySelectorAll('.menu-item-has-children').forEach(item => {
            item.addEventListener('mouseenter', () => {
                const submenu = item.querySelector('.sub-menu');
    
                if (!submenu) return;
    
                submenu.classList.remove('flip');
    
                const rect = submenu.getBoundingClientRect();
                
                if (rect.right > window.innerWidth) {
                    submenu.classList.add('flip');
                }
            });
        });
    });

    return self;
}));