<?php

require_once "config/database.php";
require_once "config/config.php";

var_dump($_POST);

$nome = $_POST["nome"];
$email = $_POST["email"];
$message = $_POST["message"];

//Validaçoes

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "$email is a valid email address";
    header("location:" . BASE_URL);
    exit();
}

//Insercao
//

$sql =
    "INSERT INTO usuario (nome,email,message) VALUES (:nome, :email,:message)";

$stmt = $conn->prepare($sql);
$stmt->bindparam(":nome", $nome);
$stmt->bindparam(":email", $email);
$stmt->bindparam(":message", $message);
$stmt->execute();

//Retorna para a pagina Inicial
header("location:" . BASE_URL);
