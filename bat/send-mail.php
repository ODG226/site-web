<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $phone   = htmlspecialchars($_POST['phone']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $to = "mahoued226@gmail.com";   // DESTINATAIRE
    $subject = "Nouveau message depuis le site KMS";

    $body = "
    Nouveau message reçu depuis le formulaire du site :

    Nom : $name
    Téléphone : $phone
    Email : $email

    Message :
    $message
    ";

    $headers = "From: Site KMS <no-reply@gmail.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $body, $headers)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
