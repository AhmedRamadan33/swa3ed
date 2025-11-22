<script>
    (function($) {
        'use strict';

        //===== Delay Anmiation =====// 
        var drop = $('.featured-cap > *');
        $('.featured-cap').each(function() {
            var delay = 0;
            $(this).find(drop).each(function() {
                $(this).css({
                    transitionDelay: delay + 'ms'
                });
                delay += 200;
            });
        });

        //===== Header Search =====//
        $('.srch-btn').on('click', function() {
            $('.header-search').addClass('active');
            return false;
        });
        $('.srch-cls-btn').on('click', function() {
            $('.header-search').removeClass('active');
            return false;
        });

        //===== Side Panel =====//
        $(".sidepanel > span").on('click', function() {
            $(".sidepanel").toggleClass("show");
            $(this).toggleClass('spin');
            return false;
        });

        //===== Color Picker =====*/
        $('.color-picker a').on("click", function() {
            $('.color-picker a').removeClass("applied");
            $(this).addClass("applied");
            return false;
        });

        //===== Contact Form Popup =====*/
        $('.contact-btn').on('click', function() {
            $('.contact-form-model-wrap').addClass('active');
            return false;
        });
        $('.contact_us_us').on('click', function() {
            $('.contact-form-model-wrap').addClass('active');
            return false;
        });


        $('.model-close').on('click', function() {
            $('.contact-form-model-wrap').removeClass('active');
            return false;
        });

        //===== Responsive Header =====//
        $('.rspn-mnu-btn').on('click', function() {
            $('.rsnp-mnu').addClass('slidein');
            return false;
        });
        $('.rspn-mnu-cls').on('click', function() {
            $('.rsnp-mnu').removeClass('slidein');
            return false;
        });
        $('.rsnp-mnu li.menu-item-has-children > a').on('click', function() {
            $(this).parent().siblings().children('ul').slideUp();
            $(this).parent().siblings().removeClass('active');
            $(this).parent().children('ul').slideToggle();
            $(this).parent().toggleClass('active');
            return false;
        });

        //===== Scrollbar =====//
        if ($('.rsnp-mnu, .contact-form-inner').length > 0) {
            var ps = new PerfectScrollbar('.rsnp-mnu, .contact-form-inner');
        }

        //===== LightBox =====//
        if ($.isFunction($.fn.fancybox)) {
            $('[data-fancybox],[data-fancybox="gallery"]').fancybox({});
        }

        //===== Select =====//
        if ($('select').length > 0) {
            $('select').selectpicker();
        }

        //===== Circliful =====//
        if ($.isFunction($.fn.circliful)) {
            $("#suprt-prg1").circliful({
                animationStep: {{ $information->statistic1 / 15 }},
                foregroundBorderWidth: 0,
                backgroundBorderWidth: 0,
                backgroundColor: '#175783',
                foregroundColor: '#d1ad3c',
                animateInView: true,
                noPercentageSign: true,
                textColor: '#d1ad3c',
                fontColor: '#fff',
                percent: {{ $information->statistic1 }},
                text: '{{ $information->statistic_name1 }}',
                textBelow: true,
                textStyle: 'font-size: 18px'
            });

            $("#suprt-prg2").circliful({
                animationStep: {{ $information->statistic2 / 15 }},
                foregroundBorderWidth: 0,
                backgroundBorderWidth: 0,
                backgroundColor: '#175783',
                foregroundColor: '#d1ad3c',
                animateInView: true,
                noPercentageSign: true,
                textColor: '#d1ad3c',
                fontColor: '#fff',
                percent: {{ $information->statistic2 }},
                text: '{{ $information->statistic_name2 }}',
                textBelow: true,
                textStyle: 'font-size: 18px'
            });

            $("#suprt-prg3").circliful({
                animationStep: {{ $information->statistic3 / 15 }},
                foregroundBorderWidth: 0,
                backgroundBorderWidth: 0,
                backgroundColor: '#175783',
                foregroundColor: '#d1ad3c',
                animateInView: true,
                noPercentageSign: true,
                textColor: '#d1ad3c',
                fontColor: '#fff',
                percent: {{ $information->statistic3 }},
                text: '{{ $information->statistic_name3 }}',
                textBelow: true,
                textStyle: 'font-size: 18px'
            });

            $("#suprt-prg4").circliful({
                animationStep: {{ $information->statistic4 / 15 }},
                foregroundBorderWidth: 0,
                backgroundBorderWidth: 0,
                backgroundColor: '#175783',
                foregroundColor: '#e8c960',
                animateInView: true,
                noPercentageSign: true,
                textColor: '#d1ad3c',
                fontColor: '#fff',
                percent: {{ $information->statistic4 }},
                text: '{{ $information->statistic_name4 }}',
                textBelow: true,
                textStyle: 'font-size: 18px'
            });

            $("#suprt-prg5").circliful({
                animationStep: {{ $information->statistic5 / 15 }},
                foregroundBorderWidth: 0,
                backgroundBorderWidth: 0,
                backgroundColor: '#175783',
                foregroundColor: '#e8c960',
                animateInView: true,
                noPercentageSign: true,
                textColor: '#d1ad3c',
                fontColor: '#fff',
                percent: {{ $information->statistic5 }},
                text: '{{ $information->statistic_name5 }}',
                textBelow: true,
                textStyle: 'font-size: 18px'
            });

            $("#suprt-prg6").circliful({
                animationStep: 5,
                foregroundBorderWidth: 0,
                backgroundBorderWidth: 0,
                backgroundColor: '#175783',
                foregroundColor: '#e8c960',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#fff',
                percent: 75,
                text: 'Feed Hungry',
                textBelow: true,
                textStyle: 'font-size: 18px'
            });

            $("#expns-prg1").circliful({
                animationStep: 5,
                foregroundBorderWidth: 12,
                backgroundBorderWidth: 12,
                backgroundColor: '#e1e1e1',
                foregroundColor: '#2d4b6f',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#a1a1a1',
                percent: 46,
            });

            $("#expns-prg2").circliful({
                animationStep: 5,
                foregroundBorderWidth: 12,
                backgroundBorderWidth: 12,
                backgroundColor: '#e1e1e1',
                foregroundColor: '#2d4b6f',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#a1a1a1',
                percent: 60,
            });

            $("#expns-prg3").circliful({
                animationStep: 5,
                foregroundBorderWidth: 12,
                backgroundBorderWidth: 12,
                backgroundColor: '#e1e1e1',
                foregroundColor: '#2d4b6f',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#a1a1a1',
                percent: 50,
            });

            $("#expns-prg4").circliful({
                animationStep: 5,
                foregroundBorderWidth: 12,
                backgroundBorderWidth: 12,
                backgroundColor: '#e1e1e1',
                foregroundColor: '#2d4b6f',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#a1a1a1',
                percent: 46,
            });

            $("#expns-prg5").circliful({
                animationStep: 5,
                foregroundBorderWidth: 12,
                backgroundBorderWidth: 12,
                backgroundColor: '#e1e1e1',
                foregroundColor: '#2d4b6f',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#a1a1a1',
                percent: 60,
            });

            $("#expns-prg6").circliful({
                animationStep: 5,
                foregroundBorderWidth: 12,
                backgroundBorderWidth: 12,
                backgroundColor: '#e1e1e1',
                foregroundColor: '#2d4b6f',
                animateInView: true,
                textColor: '#d1ad3c',
                fontColor: '#a1a1a1',
                percent: 50,
            });
        }

        //===== Count Down =====//
        if ($.isFunction($.fn.downCount)) {
            $('.cwnt-tim').downCount({
                date: '12/12/2019 12:00:00',
                offset: +5
            });
        }

        //===== Owl Carousel =====//
        if ($.isFunction($.fn.owlCarousel)) {

            //=== Featured Area Carousel ===//
            $('.featured-area').owlCarousel({
                autoplay: true,
                smartSpeed: 2000,
                loop: true,
                items: 1,
                dots: false,
                slideSpeed: 15000,
                autoplayHoverPause: true,
                nav: false,
                margin: 0,
                animateIn: 'fadeIn',
                animateOut: 'fadeOut',
                navText: [
                    "<i class='fa fa-angle-up'></i>",
                    "<i class='fa fa-angle-down'></i>"
                ]
            });

            //=== Featured Area Style 2 Carousel ===//
            $('.featured-area2').owlCarousel({
                autoplay: true,
                smartSpeed: 2000,
                loop: true,
                items: 1,
                dots: true,
                slideSpeed: 15000,
                autoplayHoverPause: true,
                nav: true,
                margin: 0,
                animateIn: 'fadeIn',
                animateOut: 'fadeOut',
                navText: [
                    "<i class='flaticon-left-arrow'></i>",
                    "<i class='flaticon-right-arrow'></i>"
                ]
            });

            //=== Testimonials Carousel ===//
            $('.testi-car').owlCarousel({
                autoplay: true,
                smartSpeed: 2000,
                loop: true,
                items: 4,
                dots: false,
                slideSpeed: 15000,
                autoplayHoverPause: true,
                nav: false,
                margin: 0,
                animateIn: 'fadeIn',
                animateOut: 'fadeOut',
                navText: [
                    "<i class='fa fa-angle-up'></i>",
                    "<i class='fa fa-angle-down'></i>"
                ]
            });

        }
        //=== our parnters Carousel ===//
        $('.our-partner').owlCarousel({
            autoplay: true,
            smartSpeed: 2000,
            loop: true,
            dots: false,
            slideSpeed: 15000,
            autoplayHoverPause: true,
            nav: false,
            margin: 20,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut',
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                800: {
                    items: 3
                },
                1000: {
                    items: 4
                }
            }
        });
        //=== news-section Carousel ===//
        $('.news-section').owlCarousel({
            autoplay: true,
            smartSpeed: 2000,
            loop: true,
            dots: false,
            slideSpeed: 15000,
            autoplayHoverPause: true,
            nav: true, // Enable navigation arrows
            margin: 20,
            animateIn: 'fadeIn',
            animateOut: 'fadeOut',
            navText: [
                "<i class='fa fa-angle-left'></i>", 
                "<i class='fa fa-angle-right'></i>" 
            ],
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                800: {
                    items: 3
                },
                1000: {
                    items: 4
                }
            }
        });

    })(window.jQuery); //===== Document Ready Ends =====//


    $(window).on('load', function() {
        'use strict';
        $('.pageloader-wrap').fadeOut('slow');

        var header_height2 = $('header.style2').innerHeight();
        $('main').css({
            'padding-top': header_height2
        });


        //===== Isotope =====//
        if (jQuery('.fltr-itm').length > 0) {
            if (jQuery().isotope) {
                var jQuerycontainer = jQuery('.masonry'); // cache container
                jQuerycontainer.isotope({
                    itemSelector: '.fltr-itm',
                    columnWidth: 1,
                    layoutMode: 'fitRows',
                });
                jQuery('.fltr-lnks a').on('click', function() {
                    var selector = jQuery(this).attr('data-filter');
                    jQuery('.fltr-lnks li').removeClass('active');
                    jQuery(this).parent().addClass('active');
                    jQuerycontainer.isotope({
                        filter: selector
                    });
                    return false;
                });
                jQuerycontainer.isotope('layout'); // layout/layout
            }

            jQuery(window).on('resize', function() {
                if (jQuery().isotope) {
                    jQuery('.masonry').isotope('layout'); // layout/relayout on window resize
                }
            });
        }
    }); //===== Window onLoad Ends =====//

    //===== Sticky Header =====//
    $(window).on('scroll', function() {
        'use strict';

        var header_height = $('header').innerHeight();

        var scroll = $(window).scrollTop();
        if (scroll >= header_height) {
            $('header').addClass('sticky-active');
        } else {
            $('header').removeClass('sticky-active');
        }
    }); //===== Window onScroll Ends =====//
</script>
