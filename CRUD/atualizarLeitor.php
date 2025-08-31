<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die('Método inválido.');
}

$id          = (int)($_POST['id'] ?? 0);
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

if ($id <= 0) { die('ID inválido.'); }

$stmt = $conn->prepare(
  "UPDATE LEITOR SET
     nome=?, cpf=?, nascimento=?, sexo=?, email=?, telefone=?, cep=?, logradouro=?, numero=?, bairro=?, cidade=?, uf=?
   WHERE id=?"
);
$stmt->bind_param(
  "ssssssssssssi",
  $nome, $cpf, $nascimento, $sexo, $email, $telefone, $cep, $logradouro, $numero, $bairro, $cidade, $uf, $id
);
$stmt->execute();

$stmt->close();
$conn->close();


header("Location: listaLeitor.php");
exit;
