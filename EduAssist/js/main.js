$('.client-wrapper').slick({
    infinite: true,
    slidesToShow: 3,
    slidesToScroll: 3,
    arrows: false,
    dots: true,
    responsive: [{
            breakpoint: 1024,
            settings: {
                infinite: true,
                slidesToShow: 3,
                slidesToScroll: 3,
                arrows: false,
            }
        },
        {
            breakpoint: 600,
            settings: {
                infinite: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
            }
        },
        {
            breakpoint: 480,
            settings: {
                infinite: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
            }
        }
    ]
});

$('.team-slider').slick({
    infinite: true,
    slidesToShow: 4,
    slidesToScroll: 4,
    arrows: false,
    dots: true,
    responsive: [{
            breakpoint: 1024,
            settings: {
                infinite: true,
                slidesToShow: 3,
                slidesToScroll: 3,
                arrows: false,
            }
        },
        {
            breakpoint: 600,
            settings: {
                infinite: true,
                slidesToShow: 2,
                slidesToScroll: 2,
                arrows: false,
            }
        },
        {
            breakpoint: 480,
            settings: {
                infinite: true,
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
            }
        }
    ]
});
$(document).ready(function() {
            $('#auto-response').fadeOut(12000);
        });
            window.cookieconsent.initialise({
                "palette": {
                    "popup": {
                        "background": "#000"
                    },
                    "button": {
                        "background": "#4f52d0"
                    }
                },
                "theme": "classic",
                "content": {
                    "message": "Our site uses cookies that enable us to provide you with the best of the features. ",
                    "dismiss": "I Accept ",
                    "link": "Privacy Policy",
                    "href": "privacy.php",
                    "link": "Privacy Policy",
                    "href": "privacy.php"
                }
            });
$(window).scroll(function () {
    var scrollPos = $(window).scrollTop();
    if (scrollPos > 120) {
        $('#custom-navbar').addClass('sticky');
    }
    else {
        $('#custom-navbar').removeClass('sticky');
    }
});


var a = 0;
$(window).scroll(function() {

  var oTop = $('#counter').offset().top - window.innerHeight;
  if (a == 0 && $(window).scrollTop() > oTop) {
    $('.counter-value').each(function() {
      var $this = $(this),
        countTo = $this.attr('data-count');
      $({
        countNum: $this.text()
      }).animate({
          countNum: countTo
        },

        {

          duration: 2000,
          easing: 'swing',
          step: function() {
            $this.text(Math.floor(this.countNum));
          },
          complete: function() {
            $this.text(this.countNum);
            //alert('finished');
          }

        });
    });
    a = 1;
  }

});

