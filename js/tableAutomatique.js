


$(document).on('change', '.familleClass2', (event) => {

        $('.TVAClass2').val( event.target.options[event.target.selectedIndex].dataset.attrtva *100);
        $('.TVAvalue2').text(event.target.options[event.target.selectedIndex].dataset.attrtva *100);

        if($('.prixAchatClass2').val() != '' && $('.prixHTClass2').val !='' ){

            var T = $('.prixHTClass2').val() * (1+ $('.TVAClass2').val()/100);
            $('.prixTTCClass2').val(Math.round((T + Number.EPSILON) * 100) / 100);
         }

     });

// Si il s'agit d'un service, il n'y a pas de stock a proprement parlé:

$(document).on('change', '.typeClass2',  (event) => {
        if(event.target.value == 'Service'){
          $('.quantiteClass2').val(0);
          $('.prixAchatClass2').val(0);
          $('.margeNumClass2').val($('.prixHTClass2').val());
          $('.margePourcentClass2').val(100);
        }
        else {
          $('.quantiteClass2').val('');
        }

    })

$(document).on('change', '.prixHTClass2', function(e) {
    if(e.originalEvent){

        if($('.prixAchatClass2').val() != '' ){

            if( $('.prixAchatClass2').val() == 0){
                $('.margePourcentClass2').val(100);
            }
            else {
                var MP = ((($('.prixHTClass2').val() - $('.prixAchatClass2').val() )/ $('.prixAchatClass2').val())) *100 ;
                $('.margePourcentClass2').val(Math.round((MP + Number.EPSILON) * 100) / 100) ;
            }
            var MN = $('.prixHTClass2').val() - $('.prixAchatClass2').val();
            $('.margeNumClass2').val(Math.round((MN + Number.EPSILON) * 100) / 100) ;

            if($('.TVAClass2').val() != ''){
                var T = $('.prixHTClass2').val() * (1+ $('.TVAClass2').val()/100);
                $('.prixTTCClass2').val(Math.round((T + Number.EPSILON) * 100) / 100);
            }
        }

    }
});



$(document).on('change', '.prixAchatClass2', function(e) {
    if(e.originalEvent){
        if($('.prixHTClass2').val() != '' ){
            var MN = $('.prixHTClass2').val() - $('.prixAchatClass2').val();
            $('.margeNumClass2').val(Math.round((MN + Number.EPSILON) * 100) / 100) ;

            if( $('.prixAchatClass2').val() == 0){
                $('.margePourcentClass2').val(100);
            }
            else {
                var MP = ((($('.prixHTClass2').val() - $('.prixAchatClass2').val() )/ $('.prixAchatClass2').val())) *100 ;
                $('.margePourcentClass2').val(Math.round((MP + Number.EPSILON) * 100) / 100) ;
            }

            if($('.TVAClass2').val() != ''){
                var T = $('.prixHTClass2').val() * (1+ $('.TVAClass2').val()/100);
                $('.prixTTCClass2').val(Math.round((T + Number.EPSILON) * 100) / 100);
          }
        }
    }
});

$(document).on('change', '.prixTTCClass2', function(e) {
    if(e.originalEvent){
        if($('.prixAchatClass2').val() != '' && $('.TVAClass2').val() != ''){
            var HT = $('.prixTTCClass2').val() / (1 + ( $('.TVAClass2').val() /100 ));
            $('.prixHTClass2').val(Math.round((HT + Number.EPSILON) * 100) / 100);

            if($('.prixAchatClass2').val() == 0 ) {
                $('.margePourcentClass2').val(100);
            }
            else {
                var MP = ((($('.prixHTClass2').val() - $('.prixAchatClass2').val() )/ $('.prixAchatClass2').val())) *100 ;
                $('.margePourcentClass2').val(Math.round((MP + Number.EPSILON) * 100) / 100 ) ;
            }

            var MN = $('.prixHTClass2').val() - $('.prixAchatClass2').val();
            $('.margeNumClass2').val(Math.round((MN + Number.EPSILON) * 100) / 100) ;
        }
    }
});

$(document).on('change', '.margeNumClass2', function(e) {
    if(e.originalEvent){
        if($('.prixAchatClass2').val() != '' ){
            var HT = parseFloat($('.margeNumClass2').val()) +  parseFloat($('.prixAchatClass2').val());
            $('.prixHTClass2').val(Math.round((HT + Number.EPSILON) * 100) / 100);

            if($('.prixAchatClass2').val() == 0 ) {
                $('.margePourcentClass2').val(100);
            }
            else {
                var MP = ((($('.prixHTClass2').val() - $('.prixAchatClass2').val() )/ $('.prixAchatClass2').val())) *100 ;
                $('.margePourcentClass2').val(Math.round((MP + Number.EPSILON) * 100) / 100 ) ;
            }
            if($('.TVAClass2').val() != ''){
                var T = $('.prixHTClass2').val() * (1+ $('.TVAClass2').val()/100);
                $('.prixTTCClass2').val(Math.round((T + Number.EPSILON) * 100) / 100);
            }
        }
    }
});

$(document).on('change', '.margePourcentClass2', function(e) {
    if(e.originalEvent){
        if($('.prixAchatClass2').val() != '' ){

            var A = parseFloat($('.prixAchatClass2').val());
            var M = parseFloat($('.margePourcentClass2').val());

            HT = A + A * M /100;
            $('.prixHTClass2').val(Math.round((HT + Number.EPSILON) * 100) / 100 );

            MN = $('.prixHTClass2').val() - $('.prixAchatClass2').val();
            $('.margeNumClass2').val( Math.round((MN + Number.EPSILON) * 100) / 100 );
            if($('.TVAClass2').val() != ''){
                var T = $('.prixHTClass2').val() * (1+ $('.TVAClass2').val()/100);
                $('.prixTTCClass2').val(Math.round((T + Number.EPSILON) * 100) / 100);
            }
        }
    }
});