<!DOCTYPE html>
<!--
Script "Page Facturation"
-->

<?php $menustatus = 9; 
?>

<?php
		require_once('./config/conx.php');

        $bdd = conx_bdd();

        $sqlMoyens = "SELECT * FROM moyendepaiement ORDER BY id;";
        $reqMoyen = $bdd->query($sqlMoyens);
        $resultMoyen = $reqMoyen->fetchAll(PDO::FETCH_ASSOC);
?>

<html>


    <?php require ('./view/header.php');?>

    <body>
        <?php include("menu.php"); ?>
        <br>
        <br>
        <br>
        <br>
        <h3 class="mx-auto">Echeance clients</h3>
        <div class="page-section container-fluid col-lg-6 mx-auto my-5" id="client_form">
            <div class="row">
                <fieldset class="col-sm">
                    <center><h4>Saisissez votre paterne</h4></center>
                    <form method="post" id="patern" action="./facturecheance.php">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="client">Clients<span>*</span>:</label>
                                <input type="text" name="client" id="client" class="form-control " autofocus>
                            </div> 
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="cp">De :</label>
                                <input type="date" name="begin" id="begin" class="form-control">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="à">à :</label>
                                <input type="date" name="end" id="end" class="form-control">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="solde">Soldés :</label>
                                <input type="radio" name="soldes" value="solde" id="soldes">
                            </div>
                            <div class="form-group col-md-4">
                                <label for='non-solde'>Non-Soldés :</label>
                                <input type="radio" name="soldes" value="non_soldes" id="soldes">
                            </div>
                            <div class="form-group col-md-4">
                                <label for='non-solde'>Les Deux :</label>
                                <input type="radio" name="soldes" value="les_deux" id="soldes" checked>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="moyen">Moyen de paiment</label>
                                <select class="custom-select" name="moyen" id="moyen">
                                    <option value="0" selected>Tout</option>
                                    <?php
                                        foreach ($resultMoyen as $key => $moyen):
                                    ?>
                                    <option value="<?php echo $moyen['id']?>"><?php echo $moyen['moyen']; ?></option>
                                    <?php
                                        endforeach;
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 mx-auto">
                            <button class="btn btn-outline-danger btn-rounded btn-block z-depth-0 my-4 " type="submit">Valider</button>
                        </div>
                        <p><span>*</span>Utiliser ',' pour ajouter plusieurs personnes</p>
                    </form>
                </fieldset>
            </div>
        </div>
    </body>

    <footer>
        <script type="text/javascript">
            console.log($("#client").val());
            $(function() {
                $("#patern").submit(function(event){
                    var client = $("#client").val();
                    var begin = $("#begin").val();
                    var end = $("#end").val();
                    var solder = $('input[name="soldes"]:checked').val() || '';
                    $.ajax({
                        type: "POST",
                        url: "./facturecheance.php",
                        data: solder,
                        success: function() {
                            $("#patern").html("<span>Formulaire bien envoyer !!!</span>");
                        },
                        error: function() {
                            $("#patern").html("<span>Error 500</span>");
                        }
                    });
                });
            });

            $(function () {
                $("#client").autocomplete({
                    source: "search3.php",
                    minLength: 1,
                    select: function (event, ui) {
                    }
                });
            });
        </script>
    </footer>

</html>

<style type="text/css">
    .selected{
      background: #add8e6 !important; 
    }
</style>