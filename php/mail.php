<?php
// Importer les classes de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// ---------------------------------------------------------
// CHARGEMENT DE LA LIBRAIRIE
// ---------------------------------------------------------

// CAS 1 : Si tu as utilisé Composer

// CAS 2 : Si tu as téléchargé les fichiers manuellement (décommente ces lignes)
// require 'PHPMailer/src/Exception.php';
// require 'PHPMailer/src/PHPMailer.php';
// require 'PHPMailer/src/SMTP.php';


// ---------------------------------------------------------
// CONFIGURATION ET ENVOI
// ---------------------------------------------------------


class Mail {
    private $mail;
    private $link = 'http://localhost/projetAstuscool/'; 
    public function __construct(){
        $this->mail = new PHPMailer(true);  // Création d'une nouvelle instance. 'true' active les exceptions (erreurs détaillées)
        try {
            $this->mail->isSMTP();                                            // Dire qu'on utilise SMTP
            $this->mail->Host       = 'smtp.gmail.com';                       // Le serveur de Gmail
            $this->mail->SMTPAuth   = true;                                   // Activer l'authentification
            $this->mail->Username   = 'astuschool@gmail.com';                  // Ton adresse Gmail
            $this->mail->Password   = 'mryt sfui wdoe obte';                  // TON MOT DE PASSE D'APPLICATION (le code de 16 lettres)
            $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Chiffrement TLS
            $this->mail->Port       = 587;      
            $this->mail->setFrom('astuschool@gmail.com', 'AstuSchool');  
        } catch (Exception $e) {
            echo "Le message n'a pas pu être envoyé. Erreur Mailer : {$this->mail->ErrorInfo}";
        }  
    }
    
    
    function MailResetPassword($email){
        try {
            $this->mail->addAddress($email);
            $this->mail->isHTML(true);                                        // Format HTML
            $this->mail->Subject = 'Réinitialisation de votre mot de passe';
            $db = new Mypdo();
            $token = $db->createToken($db->getUserByEmail($email)['id_user']);
            $this->mail->Body    = 'Bonjour, <br> Voici votre lien pour changer de mot de passe : <a href="'.$this->link.'php/authentication/reset.php?token='.$token.'">Cliquez ici</a>';
            $this->mail->AltBody = 'Bonjour, voici votre lien : '.$this->link.'php/authentication/reset.php?token='.$token; // Version texte brut pour les vieux clients mail

            $this->mail->send();
            echo 'Le message a bien été envoyé !';
        } catch (Exception $e) {
            echo "Le message n'a pas pu être envoyé. Erreur Mailer : {$this->mail->ErrorInfo}";
        }
    }
}
?>