<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Curățăm datele trimise
    $nume    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subiect = htmlspecialchars($_POST['subject']);
    $mesaj   = htmlspecialchars($_POST['message']);

    // Emailul destinatar
    $to = "colormetlux@gmail.com";

    // Subiect și corpul emailului
    $subject = "Formular contact: $subiect";
    $body = "Ai primit un mesaj de pe site.\n\n"
          . "Nume: $nume\n"
          . "Email: $email\n"
          . "Subiect: $subiect\n"
          . "Mesaj:\n$mesaj";

    // Header pentru răspuns direct
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Trimitem emailul
        if (mail($to, $subject, $body, $headers)) {
        echo json_encode([
            "success" => true,
            "message" => "Mesajul a fost trimis cu succes. Echipa CNC MetLaser Pro vă va răspunde în cel mai scurt timp posibil."
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Eroare la trimiterea mesajului. Încercați din nou."
        ]);
    }
?>