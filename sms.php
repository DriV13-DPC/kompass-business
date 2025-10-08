<script type="text/javascript">
setTimeout(
function ( )
{
  self.close();
}, 3000 );
</script>

<?php
/**
 * Envoie un SMS puis affiche la liste des SMS en attente d’envoi.
 * 
 * Rendez-vous sur https://api.ovh.com/createToken/index.cgi?GET=/sms&GET=/sms/*&PUT=/sms/*&DELETE=/sms/*&POST=/sms/*
 * pour générer les clés d'accès API pour:
 *
 * GET /sms
 * GET /sms/*
 * POST /sms/*
 * PUT /sms/*
 * DELETE /sms/*
 */

require __DIR__ . '/vendor/autoload.php';
use \Ovh\Api;

if(isset($_GET['q']))
{
    $num = $_GET['q'];
    $num = substr($num,1,9);
    $pre = '+262';

    if(substr($num, 0, 3) == '262')
    {
        $pre = 'NO';
    }
    else if(substr($num, 0, 3) == '692' || substr($num, 0, 3) == '693')
    {
        $pre = '+262';
    }
    else
    {
        $pre = '+33';
    }

    if($pre != 'NO')
    {
        $receiver = $pre.$num;

        $endpoint = 'ovh-eu';
        $applicationKey = "OxfWL8QevPhbEVIk";
        $applicationSecret = "5oo7vecK4B8APmetOecawNXtz5x8ERC0";
        $consumer_key = "Errvr3VmCZFUFRtNQCJTjetSV3uqpb0B";

        $conn = new Api(    $applicationKey,
                            $applicationSecret,
                            $endpoint,
                            $consumer_key);

        $smsServices = $conn->get('/sms/');
        // foreach ($smsServices as $smsService) {

        //     print_r($smsService);
        // }

        // $senders = $conn->get('/sms/'. $smsServices[0] . '/senders/');
        // foreach ($senders as $sender) {

        //     print_r($sender);
        // }




        $content = (object) array(
            "charset"=> "UTF-8",
            "class"=> "phoneDisplay",
            "coding"=> "7bit",
            "message"=> "Bonjour les opérations sur votre ordinateur sont terminées. Pour plus d'informations contactez-nous au 0262401337, l'équipe DEPANNPC. Nepasrépondre.",
            "noStopClause"=> true,
            "priority"=> "high",
            "receivers"=> [ "$receiver"],
            "senderForResponse"=> false,
            "sender"=> "DEPANNPC",
            "validityPeriod"=> 2880
        );
        $resultPostJob = $conn->post('/sms/'. $smsServices[0] . '/jobs/', $content);

        // print_r($resultPostJob);

        // $smsJobs = $conn->get('/sms/'. $smsServices[0] . '/jobs/');
        // print_r($smsJobs);

        if($resultPostJob['totalCreditsRemoved'] > 0){
            echo 'SMS envoyé avec succès';
        } else {
            echo "Une erreur est survenu avec lors de l'envoi du SMS, contactez un administrateur";
        }
    }
}
else
{
    echo "AUCUN NUMERO DE TELEPHONE CORRESPONDANT !";
}
?>