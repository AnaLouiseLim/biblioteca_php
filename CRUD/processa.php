<?php
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Método inválido.");
}

$nome        = $_POST['nome'] ?? '';
$cpf         = $_POST['cpf'] ?? '';
$nascimento  = $_POST['nascimento'] ?? '';
$sexo        = $_POST['sexo'] ?? '';
$email       = $_POST['email'] ?? '';
$telefone    = $_POST['telefone'] ?? '';
$cep         = $_POST['cep'] ?? '';
$logradouro  = $_POST['logradouro'] ?? '';
$numero      = $_POST['numero'] ?? '';
$bairro      = $_POST['bairro'] ?? '';
$cidade      = $_POST['cidade'] ?? '';
$uf          = $_POST['uf'] ?? '';

$sql = "INSERT INTO LEITOR 
  (nome, cpf, nascimento, sexo, email, telefone, cep, logradouro, numero, bairro, cidade, uf)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
  "ssssssssssss",
  $nome, $cpf, $nascimento, $sexo, $email, $telefone,
  $cep, $logradouro, $numero, $bairro, $cidade, $uf
);

if ($stmt->execute()) {
 
  echo "
  <!DOCTYPE html>
  <html lang='pt-br'>
  <head>
    <meta charset='UTF-8'>
    <meta http-equiv='refresh' content='2;url=listaLeitor.php'>
    <title>Cadastro realizado</title>
    <link rel='stylesheet' href='styles.css'>
  </head>
  <body>
    <main class='container'>
      <div class='form-card' style='text-align:center'>
        <h1>Usuário cadastrado com sucesso!</h1>
        <p>Você será redirecionado em alguns segundos...</p>
        <a class='btn primary' href='listaLeitor.php'>Ir agora</a>
      </div>
    </main>
  </body>
  </html>";
} else {
  echo "Erro ao cadastrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
