<!DOCTYPE html>
<!--
Script "Fiche segment"
-->

<?php $menustatus = 3; 

?>
<html>


    <?php require ('./view/header.php');

    if (isset ($_POST['action']) ){
        
        switch ($_POST['action']) {
            case 'addsegment': 
                if ( !empty($_POST['nomsegment'])) 
                {
                    $rs = add_segment( $_POST['nomsegment'],
                                    isset( $_POST['commentaire'] ) ? $_POST['commentaire'] : null);
                    
                    if ($rs != false){
                        //pas d'erreur
                        $msg =  '  <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <strong>Ajout réussi !</strong> Le segment a bien été ajouté au registre.
                                    </div>';
                    }else{
                        //erreur
                        $msg = ' <div class="alert alert-danger alert-dismissible">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Erreur !</strong> Le segment n\'a pas été ajouté, vérifier le formulaire.
                                </div>';
                    }
                }
                break; 
                
            case 'deletesegment' : 
                if (isset( $_POST['idsegment'] ) ){
                    $sql = 'DELETE FROM segmentation WHERE idsegment=:idsegment';
                    $stmt = $bdd->prepare($sql);
                    $rs = $stmt->execute(array( ':idsegment' => $_POST['idsegment'] ) );
                }
                break ; 
            default  : 
                $msg = ' <div class="alert alert-danger alert-dismissible">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Erreur !</strong> Aucune action spécifiée
                </div>';

        }

    }

    ?>


<script type="text/javascript">

// Récupération des information segments, chargé dans la variable dataSet

$(document).ready(function(){
    var dataSet = $.parseJSON($.ajax({
        url:  'php/tableSegment/allSegmentReq.php',
        dataType: "json", 
        async: false
    }).responseText);


// Generation de la DataTable qui contient les informations segments et les boutons

$(document).ready(function() {
    $('#newTableSegment').DataTable( {
        data: dataSet,
        "language": {
              "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/French.json"
          },
        columns: [
            { title: "idsegment " },
            { title: "nomsegment" },
            { title: "commentaire" },
            {
                // data prend la valeur de l'id du segment pour les 3 boutons
                'data': "idsegment", 
                "searchable": false,
                 'render': function (data, type, row) {
                               return '<button type="button" class="btn btn-secondary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width:115px;">Menu</button><div class="dropdown-menu dropdown-menu-right"><button type="button" class="modifBtn btn dropdown-item" value="'+ data +'">Modifier</button><button type="button" class="supprBtn btn dropdown-item" value="'+ data +'">Supprimer</button></div>'
                           }
            }
        ]});
    });
});

// Generation dynamique du modal de suppression lors d'un click bouton

$(document).on('click', '.supprBtn', function(){
    $('.modal-dialog').load('php/tableSegment/supprSegmentModal.php?idseg='+$(this).attr('value'),function(){
        $('#supprModal').modal({show:true});
    });
});

// Generation dynamique du modal de modification lors d'un click bouton

$(document).on('click', '.modifBtn', function(){
    $('.modal-content').load('php/tableSegment/modifSegmentModal.php?idseg='+$(this).attr('value'),function(){
        $('#modalModification').modal({show:true});
    });
});

</script>

    <body>
        <script>
            function modifySegment(ref, txt) {
                ref = ref.toString();
                if (ref == "") {
                    document.getElementById(txt + "" + ref).innerHTML = "";
                    return;
                }
                if (window.XMLHttpRequest) {
                    // code for IE7+, Firefox, Chrome, Opera, Safari
                    xmlhttp = new XMLHttpRequest();
                } else { // code for IE6, IE5
                    xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
                }
                xmlhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById(txt + "" + ref).innerHTML = this.responseText;
                    }
                }
                var nomsegment = document.getElementById("nomModif").value;
                var commentaire = document.getElementById("commentaireModif" ).value;
                var id = document.getElementById("idModif").value;

                xmlhttp.open("GET", "modifysegment.php?q=" + ref + "&id=" + id + "&nomseg=" + nomsegment + "&comm=" + commentaire, true);
                xmlhttp.send();
            }
        </script>

        <?php 
            include("menu.php");     
        ?>
        <div class="page-section container-fluid col-lg-6 mx-auto my-5" id="segment_form">
            <!--tableau liste segment -->
            <?php     
                if (isset($msg)) echo $msg; 
            ?>
            <h3 class="mx-auto">Nouveau segment</h3>
            <form method="post" >
                <input type='hidden'  name='action' value='addsegment' />

                <div class="row">
                    <fieldset class="col-sm ">
                        <h4>Informations du segment</h4>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="nomsegment">Nom<span>*</span></label>
                                <input type="text" name="nomsegment" id="nomsegment" class="form-control " placeholder="Nom du segment" required autofocus />
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="commentaire">Commentaire</label>
                            <textarea name="commentaire" id="commentaire" rows="5" cols="45" style="resize:none;" class="form-control" placeholder="Branche ... de depannpc"></textarea>
                        </div>
                    </fieldset>
                </div>
                <div class="col-lg-3 mx-auto">
                    <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
                </div>
            </form>
        </div>

        <div class="page-section container-fluid col-lg-11 mx-auto" id="segment_list">
            <h3>Liste des segments</h3>

            <table id="newTableSegment" class="display table" width="100%" />

            <!--Modal de suppression -->

             <div class="modal fade" id="supprModal" tabindex="-1" role="dialog" aria-labelledby="supprModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <!-- Contenus dynamique -->
                </div>
             </div>

            <!-- Fin de modal de suppression -->

            <!-- Modal de modification -->

            <div class="modal fade" id="modalModification" tabindex="-1" role="dialog" aria-labelledby="modalModificationLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
  
                        </div>
                    </div>
                </div>

            <!-- Fin de modal de modification -->
        </div>
    </body>

</html>
