<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
require_once __DIR__ . '/conexao.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { die('ID inválido.'); }

$stmt = $conn->prepare(
  "SELECT id, nome, cpf, nascimento, sexo, email, telefone, cep, logradouro, numero, bairro, cidade, uf
   FROM LEITOR WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$leitor = $stmt->get_result()->fetch_assoc();
if (!$leitor) { die('Leitor não encontrado.'); }

function sel($a, $b) { return $a === $b ? 'selected' : ''; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Editar Leitor</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
<main class="container">
  <form class="form-card" action="atualizarLeitor.php" method="post">
    <h1>Editar Leitor</h1>
    <input type="hidden" name="id" value="<?= htmlspecialchars($leitor['id'], ENT_QUOTES, 'UTF-8') ?>">

    <div class="grid">
      <div class="form-group span-12">
        <label for="nome">Nome completo <span class="req">*</span></label>
        <input type="text" id="nome" name="nome" required minlength="3"
               value="<?= htmlspecialchars($leitor['nome'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-4">
        <label for="cpf">CPF <span class="req">*</span></label>
        <input type="text" id="cpf" name="cpf" required
               value="<?= htmlspecialchars($leitor['cpf'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-4">
        <label for="nascimento">Data de nascimento <span class="req">*</span></label>
        <input type="date" id="nascimento" name="nascimento" required
               value="<?= htmlspecialchars($leitor['nascimento'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-4">
        <label for="sexo">Sexo <span class="req">*</span></label>
        <select id="sexo" name="sexo" required>
          <option value="">Selecione</option>
          <option <?= sel('Feminino', $leitor['sexo']) ?>>Feminino</option>
          <option <?= sel('Masculino', $leitor['sexo']) ?>>Masculino</option>
          <option <?= sel('Outro', $leitor['sexo']) ?>>Outro</option>
          <option <?= sel('Prefiro não informar', $leitor['sexo']) ?>>Prefiro não informar</option>
        </select>
      </div>

      <div class="form-group span-8">
        <label for="email">E-mail <span class="req">*</span></label>
        <input type="email" id="email" name="email" required
               value="<?= htmlspecialchars($leitor['email'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-4">
        <label for="telefone">Telefone <span class="req">*</span></label>
        <input type="tel" id="telefone" name="telefone" required
               value="<?= htmlspecialchars($leitor['telefone'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-3">
        <label for="cep">CEP <span class="req">*</span></label>
        <input type="text" id="cep" name="cep" required
               value="<?= htmlspecialchars($leitor['cep'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-7">
        <label for="logradouro">Endereço (logradouro) <span class="req">*</span></label>
        <input type="text" id="logradouro" name="logradouro" required
               value="<?= htmlspecialchars($leitor['logradouro'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-2">
        <label for="numero">Número <span class="req">*</span></label>
        <input type="text" id="numero" name="numero" required
               value="<?= htmlspecialchars($leitor['numero'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-6">
        <label for="bairro">Bairro <span class="req">*</span></label>
        <input type="text" id="bairro" name="bairro" required
               value="<?= htmlspecialchars($leitor['bairro'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-4">
        <label for="cidade">Cidade <span class="req">*</span></label>
        <input type="text" id="cidade" name="cidade" required
               value="<?= htmlspecialchars($leitor['cidade'], ENT_QUOTES, 'UTF-8') ?>">
      </div>

      <div class="form-group span-2">
        <label for="uf">UF <span class="req">*</span></label>
        <select id="uf" name="uf" required>
          <?php
            $ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
            foreach ($ufs as $uf) {
              $s = $uf === $leitor['uf'] ? 'selected' : '';
              echo "<option $s>$uf</option>";
            }
          ?>
        </select>
      </div>
    </div>

    <div class="form-actions">
      <a class="btn secondary" href="listaLeitor.php">Cancelar</a>
      <button class="btn primary" type="submit">Salvar alterações</button>
    </div>
  </form>
</main>
</body>
</html>
<?php
$stmt->close();
$conn->close();
