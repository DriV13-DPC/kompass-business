//PAGE CLIENT

$(document).ready(function () { //affichage selecteur table page client version FR
//    $('#client').DataTable({ // uniquement table client
//        "iDisplayLength": 25,
//        "aLengthMenu": [[25, 50, 100], [25, 50, 100]],
//        "language": {
//            "url": "js/locales/French.json"
//        }
//    });
    
    
    
    if ($('.tabledata').length){
     otable = $('.tabledata').dataTable({  //toutes les tables
        "iDisplayLength": 25,
        "aLengthMenu": [[25, 50, 100], [25, 50, 100]],
        "language": {
            "url": "js/locales/French.json"
        }
    });
      }
      
});




































