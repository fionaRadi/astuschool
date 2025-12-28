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



// ---------------------------------------------------------
// CONFIGURATION ET ENVOI
// ---------------------------------------------------------


class Mail {
    private $mail;
    private $link = 'https://davin-unoratorical-disputatiously.ngrok-free.dev/astuschool/'; //lien de base vers le site web
    private $sendMail = False;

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
    
    
    function mailResetPassword($email){
        if($this->sendMail){
            try {
                $this->mail->addAddress($email);
                $this->mail->isHTML(true);                                        // Format HTML
                $this->mail->Subject = 'Reinitialisation de votre mot de passe';
                $db = new Mypdo();
                $user = $db->getUserByEmail($email);
                if (!$user) {
                    // Gérer le cas où l'email n'existe pas, si nécessaire
                    // Par exemple, ne rien faire pour ne pas révéler si un email est enregistré ou non.
                    return;
                }
                $token = $db->createToken($user['user_id']);
                $resetLink = $this->link.'php/authentication/front-reset.php?token='.$token;

                // Corps de l'e-mail au format HTML
                $this->mail->Body = '
                    <section style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 20px auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                        <section style="background-color: #4a90e2; color: white; padding: 20px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px;">AstuSchool - Réinitialisation de mot de passe</h1>
                        </section>
                        <section style="padding: 30px;">
                            <h2 style="color: #4a90e2;">Demande de réinitialisation de mot de passe</h2>
                            <p>Bonjour,</p>
                            <p>Nous avons reçu une demande pour réinitialiser le mot de passe associé à votre compte. Si vous êtes à l\'origine de cette demande, veuillez cliquer sur le bouton ci-dessous pour choisir un nouveau mot de passe :</p>
                            <p style="text-align: center; margin: 30px 0;"><a href="'.$resetLink.'" style="background-color: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-size: 16px;">Réinitialiser mon mot de passe</a></p>
                            <p>Si le bouton ne fonctionne pas, vous pouvez copier et coller le lien suivant dans votre navigateur :<br><a href="'.$resetLink.'" style="color: #4a90e2;">'.$resetLink.'</a></p>
                            <p style="font-size: 0.9em; color: #777;">Si vous n\'avez pas demandé de réinitialisation de mot de passe, vous pouvez ignorer cet e-mail en toute sécurité. Votre compte reste protégé.</p>
                            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
                            <p>Cordialement,<br>L\'équipe AstuSchool</p>
                        </section>
                        <section style="background-color: #f8f9fa; color: #888; padding: 15px; text-align: center; font-size: 0.8em;">
                            <p style="margin: 0;">Ceci est un e-mail automatique, merci de ne pas y répondre.</p>
                        </section>
                    </section>';

                // Version texte brut pour les clients mail qui ne supportent pas le HTML
                $this->mail->AltBody = "Bonjour,\n\nNous avons reçu une demande de réinitialisation du mot de passe pour votre compte AstuSchool.\n\nPour choisir un nouveau mot de passe, veuillez visiter le lien suivant :\n".$resetLink."\n\nSi vous n'êtes pas à l'origine de cette demande, veuillez ignorer cet e-mail.\n\nCordialement,\nL'équipe AstuSchool";

                $this->mail->send();
                echo 'Le message a bien été envoyé !';
            } catch (Exception $e) {
                echo "Le message n'a pas pu être envoyé. Erreur Mailer : {$this->mail->ErrorInfo}";
            }
        }
        else{
            $db = new Mypdo();
            $user = $db->getUserByEmail($email);
            if (!$user) {
                return;
            }
            $token = $db->createToken($user['user_id']);
            $resetLink = $this->link.'php/authentication/reset.php?token='.$token;
            $_SESSION["succes"][] = $resetLink;
        }
    }

    function mailVerificationCode($email, $code){
        if($this->sendMail){
            try {
                $this->mail->addAddress($email);
                $this->mail->isHTML(true);                                        // Format HTML
                $this->mail->Subject = 'Votre code de verification AstuSchool';
                // Corps de l'e-mail au format HTML
                $this->mail->Body = '
                    <section style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 20px auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                        <section style="background-color: #4a90e2; color: white; padding: 20px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px;">AstuSchool - Vérification</h1>
                        </section>
                        <section style="padding: 30px;">
                            <h2 style="color: #4a90e2;">Validez votre adresse email</h2>
                            <p>Bonjour,</p>
                            <p>Merci de vous être inscrit sur AstuSchool. Pour finaliser votre inscription, veuillez utiliser le code de vérification ci-dessous :</p>
                            
                            <section style="background-color: #f8f9fa; border: 2px dashed #4a90e2; padding: 20px; text-align: center; margin: 30px 0; border-radius: 5px;">
                                <span style="font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #333;">'.$code.'</span>
                            </section>

                            <p style="font-size: 0.9em; color: #777;">Ce code est valide pendant 15 minutes. Ne le partagez avec personne.</p>
                            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
                            <p>Cordialement,<br>L\'équipe AstuSchool</p>
                        </section>
                        <section style="background-color: #f8f9fa; color: #888; padding: 15px; text-align: center; font-size: 0.8em;">
                            <p style="margin: 0;">Ceci est un e-mail automatique, merci de ne pas y répondre.</p>
                        </section>
                    </section>';

                // Version texte brut
                $this->mail->AltBody = "Bonjour,\n\nVotre code de vérification AstuSchool est : ".$code."\n\nCe code est valide pendant 15 minutes.";
                
                $this->mail->send();
                echo 'Le message a bien été envoyé !';
            } catch (Exception $e) {
                echo "Le message n'a pas pu être envoyé. Erreur Mailer : {$this->mail->ErrorInfo}";
            }
        }
        else{
            $_SESSION["succes"][] = $code;
        }
    }

    function newConnection($email){
        if($this->sendMail){
            try {
                $this->mail->addAddress($email);
                $this->mail->isHTML(true);
                $this->mail->Subject = 'Alerte de securite - Nouvelle connexion AstuSchool';
                
                $this->mail->Body = '
                    <section style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 20px auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                        <section style="background-color: #4a90e2; color: white; padding: 20px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px;">AstuSchool - Sécurité</h1>
                        </section>
                        <section style="padding: 30px;">
                            <h2 style="color: #4a90e2;">Nouvelle connexion détectée</h2>
                            <p>Bonjour,</p>
                            <p>Une nouvelle connexion à votre compte AstuSchool vient d\'être effectuée.</p>
                            <p><strong>Date :</strong> '.date("d/m/Y à H:i").'</p>
                            
                            <p style="margin-top: 20px;">Si c\'était vous, vous pouvez ignorer cet e-mail.</p>
                            <p style="color: #d9534f; font-weight: bold;">Si ce n\'est pas vous, nous vous conseillons de changer votre mot de passe immédiatement.</p>
                            
                            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
                            <p>Cordialement,<br>L\'équipe AstuSchool</p>
                        </section>
                        <section style="background-color: #f8f9fa; color: #888; padding: 15px; text-align: center; font-size: 0.8em;">
                            <p style="margin: 0;">Ceci est un e-mail automatique de sécurité.</p>
                        </section>
                    </section>';

                $this->mail->AltBody = "Bonjour,\n\nUne nouvelle connexion a été détectée sur votre compte AstuSchool.\nSi ce n'est pas vous, changez votre mot de passe immédiatement.";
                $this->mail->send();
                echo 'Le message a bien été envoyé !';
            } catch (Exception $e) {
                echo "Le message n'a pas pu être envoyé. Erreur Mailer : {$this->mail->ErrorInfo}";
            }
        }
        else{

        }
    }

    function accountCreationConfirmation($email){
        if($this->sendMail){
            try {

                $loginLink = $this->link.'php/authentication/front-login.php';
                $this->mail->addAddress($email);
                $this->mail->isHTML(true);
                $this->mail->Subject = 'Bienvenue sur AstuSchool !';
                
                $this->mail->Body = '
                    <section style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 20px auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                        <section style="background-color: #4a90e2; color: white; padding: 20px; text-align: center;">
                            <h1 style="margin: 0; font-size: 24px;">Bienvenue sur AstuSchool !</h1>
                        </section>
                        <section style="padding: 30px;">
                            <h2 style="color: #4a90e2;">Votre compte a été créé avec succès</h2>
                            <p>Bonjour,</p>
                            <p>Nous sommes ravis de vous compter parmi nous ! Votre inscription est maintenant confirmée.</p>
                            <p>Vous pouvez dès à présent vous connecter et profiter de toutes les fonctionnalités d\'AstuSchool.</p>
                            
                            <p style="text-align: center; margin: 30px 0;">
                                <a href="'.$loginLink.'" style="background-color: #28a745; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-size: 16px;">Se connecter à mon espace</a>
                            </p>
                            
                            <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0;">
                            <p>Cordialement,<br>L\'équipe AstuSchool</p>
                        </section>
                        <section style="background-color: #f8f9fa; color: #888; padding: 15px; text-align: center; font-size: 0.8em;">
                            <p style="margin: 0;">Ceci est un e-mail automatique, merci de ne pas y répondre.</p>
                        </section>
                    </section>';

                $this->mail->AltBody = "Bonjour,\n\nVotre compte AstuSchool a été créé avec succès !\nConnectez-vous sur : ".$loginLink;
                $this->mail->send();
                echo 'Le message a bien été envoyé !';
            } catch (Exception $e) {
                echo "Le message n'a pas pu être envoyé. Erreur Mailer : {$this->mail->ErrorInfo}";
            }
        }
        else{

        }
    }
}