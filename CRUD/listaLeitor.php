<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/conexao.php';

$sql = "SELECT id, nome, cpf, nascimento, sexo, email, telefone, cep, logradouro, numero, bairro, cidade, uf
        FROM LEITOR
        ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Leitores cadastrados</title>
  <link rel="stylesheet" href="styles.css?v=3" />

</head>
<body>
<main class="container">
  <div class="form-card">
    <h1>Leitores cadastrados</h1>
    <p class="subtitle"> <strong></strong></p>

    <?php if ($result && $result->num_rows > 0): ?>
      <div style="overflow:auto;">
        <table class="tabela">
          <thead>
            <tr>
              <th>ID</th><th>Nome</th><th>CPF</th><th>Nascimento</th><th>Sexo</th>
              <th>E-mail</th><th>Telefone</th><th>CEP</th><th>Logradouro</th>
              <th>Número</th><th>Bairro</th><th>Cidade</th><th>UF</th><th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nome'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['cpf'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nascimento'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['sexo'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['telefone'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['cep'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['logradouro'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['numero'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['bairro'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['cidade'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['uf'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="acoes">
  <a class="btn edit btn-small" href="editarLeitor.php?id=<?= urlencode($row['id']) ?>">Editar</a>
  <a class="btn delete btn-small" href="excluirLeitor.php?id=<?= urlencode($row['id']) ?>">Excluir</a>
</td>


              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>Não há leitores cadastrados ainda.</p>
    <?php endif; ?>

    <div class="form-actions" style="margin-top:20px;">
      <a href="index.html" class="btn primary">Voltar ao cadastro</a>
    </div>
  </div>
</main>
</body>
</html>
<?php $conn->close(); ?>
