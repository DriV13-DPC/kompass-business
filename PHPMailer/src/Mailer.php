
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require('./src/PHPMailer.php');
require('./src/Exception.php');
require('./src/OAuth.php');
require('./src/SMTP.php');
require('./src/POP3.php');

class Mailer extends \PHPMailer\PHPmailer\PHPMailer {

    /**
     * Save email to a folder (via IMAP)
     *
     * This function will open an IMAP stream using the email
     * credentials previously specified, and will save the email
     * to a specified folder. Parameter is the folder name (ie, Sent)
     * if nothing was specified it will be saved in the inbox.
     *
     * @author David Tkachuk <http://davidrockin.com/>
     */
    public function copyToFolder($folderPath = null) {
        $message = $this->getSentMIMEMessage(); 
        $path = "INBOX" . (isset($folderPath) && !is_null($folderPath) ? ".".$folderPath : ""); // Location to save the email
        $imapStream = imap_open("{ssl0.ovh.net:465/imap/ssl}.INBOX.Sent" , "compta@depannpc.com", "France2006");

        imap_append($imapStream, "{" . $this->Host . "}" . $path, $message);
        imap_close($imapStream);
    }

}
?>