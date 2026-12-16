(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    if (typeof WOW === 'function') {
        new WOW().init();
    }


    // Fixed Navbar
    $(window).scroll(function () {
        if ($(window).width() < 992) {
            if ($(this).scrollTop() > 45) {
                $('.fixed-top').addClass('bg-white shadow');
            } else {
                $('.fixed-top').removeClass('bg-white shadow');
            }
        } else {
            if ($(this).scrollTop() > 45) {
                $('.fixed-top').addClass('bg-white shadow').css('top', -45);
            } else {
                $('.fixed-top').removeClass('bg-white shadow').css('top', 0);
            }
        }
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Testimonials carousel
    if ($.fn.owlCarousel && $(".testimonial-carousel").length) {
        $(".testimonial-carousel").owlCarousel({
            autoplay: true,
            smartSpeed: 1000,
            margin: 25,
            loop: $(".testimonial-carousel .testimonial-item").length > 3,
            center: true,
            dots: false,
            nav: true,
            navText : [
                '<i class="bi bi-chevron-left"></i>',
                '<i class="bi bi-chevron-right"></i>'
            ],
            responsive: {
                0:{
                    items:1
                },
                768:{
                    items:2
                },
                992:{
                    items:3
                }
            }
        });
    }



    // WordPress additions
    // Focus the search box when the search modal opens
    var searchModal = document.getElementById('foodySearchModal');
    if (searchModal) {
        searchModal.addEventListener('shown.bs.modal', function () {
            var input = searchModal.querySelector('input[name="s"]');
            if (input) { input.focus(); }
        });
    }

    // Auto-hide the form success/error toast
    if ($('#foodyFlash').length) {
        setTimeout(function () { $('#foodyFlash').fadeOut('slow'); }, 6000);
    }

    // Blog Grid AJAX Load More (matches blog.html)
    $('#foodyBlogLoadMore').on('click', function () {
        var $btn = $(this);
        if (typeof foodyAjax === 'undefined' || $btn.prop('disabled')) {
            return;
        }
        $btn.prop('disabled', true).text(foodyAjax.loadingText);
        $.post(foodyAjax.ajaxUrl, {
            action: 'foody_load_posts',
            nonce: foodyAjax.loadPostsNonce,
            page: $btn.data('next'),
            cat: $btn.data('cat') || 0,
            s: $btn.data('search') || ''
        }).done(function (res) {
            if (res && res.success && res.data) {
                if (res.data.html) {
                    $('#foodyBlogGrid').append(res.data.html);
                }
                if (res.data.has_more) {
                    $btn.data('next', res.data.next).prop('disabled', false).text(foodyAjax.loadMoreText);
                } else {
                    $('#foodyBlogLoadMoreWrap').remove();
                }
            } else {
                $btn.prop('disabled', false).text(foodyAjax.loadMoreText);
            }
        }).fail(function () {
            $btn.prop('disabled', false).text(foodyAjax.loadMoreText);
        });
    });

})(jQuery);
