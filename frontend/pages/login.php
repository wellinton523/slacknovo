<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Catálogo de Produtos</title>
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" 
        crossorigin="anonymous" 
    />
    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" 
    />
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/login.css">
</head>
<body class="text-center">
    
    <main class="container py-4 d-flex justify-content-center">

        <div class="card " style="width: 50%;">
            <div class="card-header">
                <div class="container text-center p-3">
                    <h2>Login de Usuário</h2>
                </div>
            </div>
            <div class="card-body">
                <form action="backend/login.php" method="POST">
                    <br>
                    <div class="row">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" placeholder="Nome de Usuário" aria-label="Username" aria-describedby="basic-addon1" name="nome_usuario" id="nome_usuario" required>
                        </div>
                        
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon2"><i class="bi bi-key"></i></span>
                            <input type="password" class="form-control" placeholder="Senha" aria-label="Senha" aria-describedby="basic-addon2" name="senha" id="senha" required>
                        </div>
                        
                        <hr class="mt-4 mb-4">
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="col btn btn-primary">
                            Entrar
                            </button>
                        </div>
                    </div>
                </form>

                <?php 
                    // Exibe a mensagem de erro (se houver) vinda do PHP
                    if (isset($_GET['erro']) && $_GET['erro'] == 1) {
                        echo '<div class="alert alert-danger mt-3" role="alert">Nome de usuário ou senha incorretos.</div>';
                    }
                ?>
            </div>
        </div>


    </main>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
</html>