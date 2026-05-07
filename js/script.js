$(document).ready(function() {
    //alert('Bienvenu!')
    //var button = $('#button')

    /* $(button).on('click', function() {
         $(this).hide();
         console.log();
     });*/

    // $('#button').hide();

    /* $(window).scroll(function() {
         console.log('scroll bougé')
         var button = $('#button')

         $(button).fadeIn();

         $(button).on('click', function(e) {
             e.preventDefault();

             $("html, body").animate({ scrollTop: 0 }, "slow");
             $(button).hide();
         });
     });*/

    var team = $('#pp'),
        Team = $('#team')

    $(team).on('onclick', function() {
        $(Team).fadeIn();
    });
    //alert('Vous êtes bel et bien en haut de la page');

    var btn = $('#button')

    btn.hide();

    $(window).scroll(function() {
        if ($(window).scrollTop() > 500) {
            btn.fadeIn();
        } else {
            btn.fadeOut();
            
        }
    });

    btn.on('click', function(e) {
        e.preventDefault();
        $('html,body').animate({ scrollTop: 0 }, '500')
    });
})
