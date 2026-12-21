<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ .
'/../../vendor/autoload.php';

function sendMail($to, $subject, $message)
{

    $mail =
    new PHPMailer(true);

    try{

        /* SMTP */

        $mail->isSMTP();

        $mail->Host =
        'smtp.gmail.com';

        $mail->SMTPAuth =
        true;

        $mail->Username =
        'infokompmijateng@gmail.com';

        $mail->Password =
        'obiktxudtbfuwdov';

        $mail->SMTPSecure =
        'tls';

        $mail->Port =
        587;

        /* SENDER */

        $mail->setFrom(

            'infokompmijateng@gmail.com',

            'E-Library'

        );

        /* RECEIVER */

        $mail->addAddress($to);

        /* CONTENT */

        $mail->isHTML(true);

        $mail->Subject =
        $subject;

        $mail->Body =
        $message;

        $mail->send();

        return true;

    }
    catch(Exception $e)
    {

        return false;

    }

}