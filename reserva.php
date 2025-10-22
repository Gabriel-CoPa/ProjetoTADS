<?php
// === CONFIGURAÇÃO DO BANCO ( pessoal q vai mexer no MySQL vcs só precisam mexer aq ta, ja deixei separado para vcs, precisam apenas mudar oq estiver com aspas, por exemplo o ''localhost'') ===
$host = "localhost";
$user = "root"; // seu usuário MySQL
$pass = ""; // sua senha MySQL
$db   = "devwork"; // nome do banco

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  http_response_code(500);
  die("Erro de conexão: " . $conn->connect_error);
}

// === RECEBE DADOS DO FORMS ===
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$data = $_POST['data'] ?? '';
$hora = $_POST['hora'] ?? '';
$espaco = $_POST['espaco'] ?? '';

// === INSERE NO BANCO ===
$stmt = $conn->prepare("INSERT INTO reservas (nome, email, telefone, data, hora, espaco) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $nome, $email, $telefone, $data, $hora, $espaco);

if ($stmt->execute()) {
  http_response_code(200);
  echo "Reserva salva com sucesso!";
} else {
  http_response_code(500);
  echo "Erro ao salvar reserva.";
}

$stmt->close();
$conn->close();
?>
