
// Preloader
  $(window).on('load', function() {
    if ($('#preloader').length) {
      $('#preloader').delay(100).fadeOut('slow', function() {
        $(this).remove();
      });
    }
  });

  $('.counter').countUp();

  // Back to top button
  $(window).scroll(function () {
    var scroll = $(window).scrollTop();
    //console.log(scroll);
    if (scroll >= 300) {
      //console.log('a');
      $(".back-to-top").addClass("scrollfixed");
      $(".footer-sticky").addClass("active");
    } else {
      //console.log('a');
      $(".back-to-top").removeClass("scrollfixed");
      $(".footer-sticky").removeClass("active");
    }
  });

$(window).scroll(function() {    
    var scroll = $(window).scrollTop();
     //console.log(scroll);
    if (scroll >= 300) {
        //console.log('a');
        $("header").addClass("scrollfixed");
        $("body").addClass("padd-top");
    } else {
        //console.log('a');
        $("header").removeClass("scrollfixed");
        $("body").removeClass("padd-top");
    }
});


$(document).ready(function(){
 $('header .mobile_menu').click(function(){
   $('header nav').toggleClass("active")
 })
});


$(document).ready(function () {
  // Testimonials read more/less
  $('.testimonials-box .read_more_btn').click(function () {
    const $box = $(this).closest('.testimonials-box');
    const $para = $box.find('p');
    $para.toggleClass("full_view");
    if ($para.hasClass("full_view")) {
      $(this).html(`Read Less <img src="static/images/arrow-right-blue.svg" />`);
    } else {
      $(this).html(`Read More <img src="static/images/arrow-right-blue.svg" />`);
    }
  });

  // About read more/less
  $('.about_more_btn').click(function () {
    $('#about_more').slideToggle(() => {
      if ($('#about_more').is(':visible')) {
        $('.about_more_btn').html(`Read Less <img src="static/images/arrow-right-blue.svg" />`);
      } else {
        $('.about_more_btn').html(`Read More <img src="static/images/arrow-right-blue.svg" />`);
      }
    });
  });
});






$(document).ready(function(){
  $('#banner-carousel,#banner-carousel-mobile').slick({
  slidesToShow: 1,
  dots:true,
  arrows: false,
  autoplay: true,
  autoplaySpeed: 3000,
  speed: 800,
  });


$('#test_slider').slick({
 slidesToShow: 6.5,
  slidesToScroll: 1, 
  dots: true,
  arrows: false,
  autoplay: false,
  autoplaySpeed: 3000,
  speed: 800,
  infinite: false,
  // initialSlide: totalSlides - 8, 
  // initialSlide: 0, 

  responsive: [
    {
      breakpoint: 1400,
      settings: {
        slidesToShow: 5.5,
        // initialSlide: 0 ,
          slidesToScroll: 1, 
      }
    },
    {
      breakpoint: 992, 
      settings: {
        slidesToShow: 3.5,
        // initialSlide: 0
      }
    },
    {
      breakpoint: 600, 
      settings: {
        slidesToShow: 1,
        // initialSlide:0
      }
    }
  ]
});





});


$(document).ready(function(){
  $('.testimonials-carousel').slick({
  slidesToShow: 3.5,
  dots:false,
  arrows: true,
  autoplay: true,
  autoplaySpeed: 3000,
  speed: 1200,
  centerMode: false,
    infinite: false,
  responsive: [
      {
        breakpoint: 1200,
        settings: {
          slidesToShow: 2,
        }
      },
      {
        breakpoint: 960,
        settings: {
          slidesToShow: 1,
        }
      }
    ]
  });
});

