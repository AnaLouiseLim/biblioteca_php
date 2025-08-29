<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
  $id = (int)($_POST['id'] ?? 0);
  if ($id <= 0) { die('ID inválido.'); }
  $stmt = $conn->prepare("DELETE FROM LEITOR WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  $conn->close();
  header("Location: listaLeitor.php");
  exit;
}


$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die('ID inválido.'); }

$stmt = $conn->prepare("SELECT id, nome FROM LEITOR WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$leitor = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$leitor) { die('Leitor não encontrado.'); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Excluir Leitor</title>
  <link rel="stylesheet" href="styles.css?v=4">

</head>
<body class="excluir">

<main class="container">
  <div class="form-card" style="text-align:center">
    <h1>Excluir leitor</h1>
    <p>Tem certeza que deseja excluir <strong><?= htmlspecialchars($leitor['nome'], ENT_QUOTES, 'UTF-8') ?></strong> (ID <?= (int)$leitor['id'] ?>)?</p>

    <form method="post" style="display:inline-block" action="excluirLeitor.php">
      <input type="hidden" name="id" value="<?= (int)$leitor['id'] ?>">
      <button class="btn" style="background:#ef4444;color:#fff;border:1px solid #ef4444" type="submit">
        Excluir definitivamente
      </button>
    </form>

    <a class="btn primary" href="listaLeitor.php" style="margin-left:8px">Cancelar</a>
  </div>
</main>
</body>
</html>
<?php $conn->close(); ?>
