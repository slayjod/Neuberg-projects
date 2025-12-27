$('.homeslider').owlCarousel( {
    autoplay: 1600, items: 1, loop: $('.homeslider').children().length>1?true: false, dots: false, smartSpeed: 1800, margin: 0, nav: true, navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"]
}

);
function initialize_owl(el) {
    el.owlCarousel( {
        autoplay:false, items:3, loop:false, margin:0, smartSpeed:1200, navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], dots:false, responsive: {
            0: {
                items: 1,
            }
            , 600: {
                items: 2,
            }
            , 768: {
                items: 3,
            }
            , 1024: {
                items: 3,
            }
        }
    }
    );
}

$(document).ready(function() {
    initialize_owl($('.owl1'));
    $('a[href="#newsevents"]').on('shown.bs.tab', function() {
        initialize_owl($('.newsevents-slider'));
    }
    );
    $('a[href="#latestblogs"]').on('shown.bs.tab', function() {
        initialize_owl($('.latblog-slider'));
    }
    );
    $(".newsevents-slider").owlCarousel( {
        autoplay:false, 
		items:4, 
		loop:false, 
		margin:0, 
		smartSpeed:1200, 
		dots:$('.newsevents-slider').children().length>4?true:false, 
		navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], responsive: {
            0: {
                items: 1,
            }
            , 580: {
                items: 2,
            }
            , 1024: {
                items: 3,
            },1200: {
                items: 4,
            }
        }
    }
    );
    $(".footeracc-slider").owlCarousel( {
        autoplay:800, items:3, loop:false, margin:0, smartSpeed:1200, pagination:false, nav:false, navigation:false, dots:false, navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], responsive: {
            0: {
                items: 3,
            }
            , 580: {
                items: 3,
            }
            , 1024: {
                items: 3,
            }
        }
    }
    );
    $(".package-slider").owlCarousel( {
        autoplay:false, items:4, loop:false, margin:0, smartSpeed:1200, nav:true, navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], dots:false, responsive: {
            0: {
                items: 1,
            }
            , 600: {
                items: 2,
            }
            , 768: {
                items: 2,
            }
            , 1024: {
                items: 3,
            }
            , 1300: {
                items: 4,
            }
        }
    }
    );
    $(".brandsingle-slider").owlCarousel({
        autoplay:false, items:2, loop:true, margin:0, smartSpeed:1200, nav:true, navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], dots:false, responsive: {
            0: {
                items: 1,
            }
            , 600: {
                items: 1,
            }
            , 768: {
                items: 3,
            }
            , 1024: {
                items: 2,
            }
            , 1300: {
                items: 2,
            }
        }
    }
    );
    $(".accsingle-slider").owlCarousel({
        autoplay:false, 
		items:6, 
		loop:true, 
		margin:0, 
		smartSpeed:1200, 
		nav:false, 
		navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], dots:false, 
		responsive: {
            0: {
                items: 1,
            }
            , 600: {
                items: 1,
            }
            , 768: {
                items: 3,
            }
            , 1024: {
                items: 4,
            }
            , 1300: {
                items: 6,
            }
        }
    }); 
	
	$(".services-slider").owlCarousel({
        autoplay:false, 
		items:2, 
		loop:true, 
		margin:0, 
		smartSpeed:1200, 
		nav:false, 
		navText:["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"], dots:false, 
		responsive: {
            0: {
                items: 1,
            }
            , 600: {
                items: 1,
            }
            , 768: {
                items: 2,
            }
            , 1024: {
                items: 2,
            }
            , 1300: {
                items: 2,
            }
        }
    });
	
    $(".testimonial-slider").owlCarousel( {
        autoplay: false, items: 1, loop: $('.testimonial-container').children().length>1?true: false, infinite: true, margin: 0, smartSpeed: 1200, nav: false, dots: true
    }
    );
    $(".aboutvideo-slider").owlCarousel( {
        autoplay: 950, items: 1, loop: $('.aboutvideo-slider').children().length>1?true: false, infinite: true, margin: 0, smartSpeed: 1200, nav: false, dots: true
    }
    );
    $('.select2').select2( {
        minimumResultsForSearch: -1, width: 'auto',
    }
    );
    $('#prefered_time').select2( {
        minimumResultsForSearch: -1, placeholder: "Select Timings",
    }
    );
    $('.location_dropdown  #selectloaction').select2( {
        width: 'auto', dropdownParent: $('.location_dropdown')
    }
    );
    $('.link').click(function() {
        var videoId=$(this).attr('data-youtubeid');
        var src='https://www.youtube.com/embed/'+videoId+'?autoplay=1&rel=0&showinfo=0';
        $('#aboutvideo').modal('open');
        $('#aboutvideo iframe').attr('src', src);
    }
    );
    $('#aboutvideo button').click(function() {
        $('#aboutvideo').modal('close');
        $('#aboutvideo iframe').removeAttr('src');
    }
    );
    $('#aboutvideo').click(function() {
        $('#aboutvideo iframe').removeAttr('src');
    }
    );
    $(".navbar-toggle").click(function() {
        if($(".main-header").hasClass("show-search")) {
            $(".main-header").removeClass("show-search");
        }
    }
    );
}

);
var wwidth=$(window).width();
scrollTop_nav();
$(window).scroll(function() {
    scrollTop_nav();
    addingAnim();
}

);
function scrollTop_nav() {
    if($(document).scrollTop()>100) {
        $('header').addClass('shrink');
    }
    else {
        $('header').removeClass('shrink');
    }
}

;
function addingAnim() {
    if($(document).scrollTop()>1) {
        $('body').addClass('animate');
    }
    else {
        $('body').removeClass('animate');
    }
}

$(".locationmodal").click(function() {
    $('#session_out .modal').addClass('triggered');
    $('#session_out .modal').modal('open');
}

);
$(".common-btn[data-target]").click(function() {
    $(".contact_wrapper")[0].reset();
}

);