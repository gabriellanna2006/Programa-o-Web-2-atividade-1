<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome  = $_POST["nome"];
    $email = $_POST["email"];

    echo "<h2>Dados recebidos</h2>";
    echo "Nome recebido: " . $nome . "<br>";
    echo "Email recebido: " . $email;

} else {
    echo "Acesso inválido.";
}
?>
