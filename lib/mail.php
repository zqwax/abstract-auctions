<?php
  function getHtmlOffer($id_auction){
    return "
    <!DOCTYPE html>
    <html>
      <head>
        <meta charset=\"UTF-8\" />
        <title>Offerta rilanciata</title>
        <style>
          /* Stili inline per compatibilità con client email */
          .button {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            font-weight: bold;
          }
        </style>
      </head>
      <body style=\"font-family: Arial, sans-serif; background-color: #f6f6f6; margin: 0; padding: 20px;\">
        <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" border=\"0\">
          <tr>
            <td align=\"center\">
              <table width=\"600\" cellpadding=\"20\" cellspacing=\"0\" border=\"0\" style=\"background-color: white; border-radius: 8px;\">
                <tr>
                  <td align=\"center\">
                    <h2 style=\"color: #333;\">La tua offerta è stata superata!</h2>
                    <p style=\"color: #555; font-size: 16px;\">
                      Qualcuno ha rilanciato sull'asta a cui avevi partecipato.<br />
                      Non perdere l’occasione: fai la tua nuova offerta ora!
                    </p>
                    <a href=\"http://lab.isit100.fe.it:8092/astavanza/g1/index.php?option=auction&id=$id_auction\" class=\"button\">Rilancia subito</a>
                    <p style=\"color: #999; font-size: 12px; margin-top: 30px;\">
                      Questo è un messaggio automatico. Non rispondere a questa email.
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </body>
    </html>";
  }

  function getHtmlRegistration($email){
    return "
      <!DOCTYPE html>
<html lang=\"it\">
<head>
  <meta charset=\"UTF-8\">
  <title>Verifica il tuo indirizzo email</title>
</head>
<body style=\"font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; margin: 0;\">
  <div style=\"max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 30px; box-sizing: border-box;\">
    <h2 style=\"color: #333333; text-align: center;\">Benvenuto!</h2>
    <p style=\"color: #555555; font-size: 16px; text-align: center;\">
      Grazie per esserti registrato. Per completare la registrazione, clicca sul pulsante qui sotto per verificare il tuo indirizzo email.
    </p>
    <div style=\"text-align: center; margin-top: 20px;\">
      <a href=\"http://lab.isit100.fe.it:8092/astavanza/g1/index.php?option=login&task=verify&email=$email\"
         style=\"display: inline-block; padding: 12px 24px; background-color: #007BFF; color: #ffffff; text-decoration: none; font-size: 16px; border-radius: 5px;\">
        Verifica Email
      </a>
    </div>
    <p style=\"color: #999999; font-size: 12px; text-align: center; margin-top: 30px;\">
      Se non hai richiesto questa email, puoi ignorarla.
    </p>
  </div>
</body>
</html>";
  }

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\SMTP;
  use PHPMailer\PHPMailer\Exception;

  function sendMail($dest, $subject, $body){
    
    require_once 'lib/PHPMailer/src/Exception.php';
    require_once 'lib/PHPMailer/src/PHPMailer.php';
    require_once 'lib/PHPMailer/src/SMTP.php';
    
    // Attivare o disattivare le eccezioni tramite la variabile
    $debug = true;
    try {
        // Creare un’istanza della classe PHPMailer
        $mail = new PHPMailer($debug);
        // Autenticazione tramite SMTP
        $mail->isSMTP();
        $mail->SMTPAuth = true;
        // Login
        $mail->Host = "smtp.gmail.com";
        $mail->Port = 587;
        $mail->Username = "astavanzag1@gmail.com";
        $mail->Password = "atxo qoda oqvs mduo";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->setFrom('astavanzag1@gmail.com', 'Astavanza');
        $mail->addAddress($dest);
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->send();
        return true;
    } catch (Exception $e) {
      return false;
    }
  }


