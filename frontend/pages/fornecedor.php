
<?php
// Inclui o arquivo de configuração/conexão com o banco de dados
include '../../backend/config/config.php';

// Ações para mostrar fornecedores existentes (Opcional, mas útil)
$sql_fornecedores = "SELECT * FROM fornecedores ORDER BY nome ASC";
$res_fornecedores = $conexao->query($sql_fornecedores);

// Lógica para verificar se há uma mensagem de sucesso ou erro (ex: após o cadastro)
$mensagem = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'success') {
        $mensagem = '<div class="alert alert-success" role="alert">Fornecedor cadastrado com sucesso!</div>';
    } elseif ($_GET['status'] == 'error') {
        $mensagem = '<div class="alert alert-danger" role="alert">Erro ao cadastrar o fornecedor. Verifique a conexão ou se o fornecedor já existe.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cadastro de Fornecedores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="#">
          <img src="assets/img/logo.svg" alt="Logo" width="100" height="90" /> 
        </a>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="/index.php">Catálogo</a></li>
            <li class="nav-item"><a class="nav-link" href="/create.php">Cadastro de Produtos</a></li>
            <li class="nav-item"><a class="nav-link active" href="/fornecedor.php">Fornecedores</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container py-4">
      <h1 class="mb-4">Cadastro de Fornecedores</h1>
      
      <?= $mensagem ?>

      <div class="row g-4">
        <div class="col-md-5 col-lg-4">
          <div class="card h-100">
            <div class="card-header fw-bold">Registrar Novo Fornecedor</div>
            <div class="card-body">
              <form method="POST" action="../../backend/src/create.php">
                <div class="mb-3">
                  <label for="nomeFornecedor" class="form-label">Nome do Fornecedor</label>
                  <input type="text" class="form-control" id="nomeFornecedor" name="nome" placeholder="Ex: Atacado de Roupas LTDA" required />
                  <input type="hidden" class="form-control" id="table" name="table" value="fornecedores"/>
                </div>
                <div class="d-grid">
                  <button type="submit" class="btn btn-primary"><i class="bi bi-person-add"></i> Cadastrar Fornecedor</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="col-md-7 col-lg-8">
          <h2 class="mb-3">Fornecedores Cadastrados</h2>
          <div class="card">
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-striped table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Nome do Fornecedor</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if ($res_fornecedores->num_rows > 0):
                      while ($row = $res_fornecedores->fetch_assoc()):
                    ?>
                        <tr>
                          <td><?= htmlspecialchars($row['id']) ?></td>
                          <td><?= htmlspecialchars($row['nome']) ?></td>
                        </tr>
                    <?php
                      endwhile;
                    else:
                      echo "<tr><td colspan='2' class='text-center'>Nenhum fornecedor cadastrado.</td></tr>";
                    endif;
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>