<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Catálogo de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="/assets/css/style.css" />
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="assets/img/logo.svg" alt="Logo" width="100" height="90" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/index.php">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/create.php">Cadastro de Produtos</a>
                    </li>
                    <div class="dropdown">
                        <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            Editar
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="/categorias.php">Categorias</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/materiais.php">Materiais</a>
                            </li>
                            <li><a class="dropdown-item" href="/cores.php">Cores</a></li>
                        </ul>
                    </div>
                    <li class="nav-item">
                        <a class="nav-link" href="/caixa.php">Caixa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Sair</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#supportModal"><i class="bi bi-info-circle"></i> Suporte</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Pesquisar produto..." aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">
                        Buscar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <header class="d-flex justify-content-between align-items-center mb-4">
            
            <div class="col-12 col-md-4 col-lg-3">
                <select class="form-select" id="sortOrderSelect" aria-label="Filtro de produtos">
                    <option value="default" selected>Filtrar por...</option>
                    <option value="price_asc">Preço: Menor para Maior</option>
                    <option value="price_desc">Preço: Maior para Menor</option>
                    <option value="name_asc">Nome: A-Z</option>
                    <option value="name_desc">Nome: Z-A</option>
                    <option value="default">Mais Recentes (Padrão)</option>
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exportPdfModal">
                    Exportar
                    <i class="bi bi-filetype-pdf" style="margin-left: 15px"></i>
                </button>
            </div>

            <div class="modal fade" id="exportPdfModal" tabindex="-1" aria-labelledby="exportPdfModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exportPdfModalLabel">
                                <i class="bi bi-gear-fill"></i> Configurar Exportação para PDF
                            </h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>
                                Selecione os critérios para gerar o relatório de produtos.
                            </p>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="exportOptions" id="exportFiltered" value="filtered" checked>
                                    <label class="form-check-label" for="exportFiltered">
                                        Exportar usando os filtros abaixo e a ordenação da página
                                    </label>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col">
                                    <label for="filterCategory" class="form-label">Categoria</label>
                                    <select class="form-select" name="filterCategory" id="filterCategory">
                                        <option value="" selected>Todas</option>
                                        <?php
                                        // Config de conexão incluída aqui apenas para popular o select
                                        include "../../backend/config/config.php";

                                        $sql_cat = "SELECT * FROM categorias ORDER BY nome ASC";
                                        $resultado_cat = $conexao->query($sql_cat);

                                        if ($resultado_cat && $resultado_cat->num_rows > 0) {
                                            while ($linha_cat = $resultado_cat->fetch_assoc()) {
                                                echo "<option value='" . $linha_cat['id'] . "'>" . htmlspecialchars($linha_cat['nome']) . "</option>";
                                            }
                                        } else {
                                            echo "<option disabled>Nenhuma categoria</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="filterGender" class="form-label">Gênero</label>
                                    <select class="form-select" name="filterGender" id="filterGender">
                                        <option value="" selected>Todos</option>
                                        <option value="masculino">Masculino</option>
                                        <option value="feminino">Feminino</option>
                                        <option value="unissex">Unissex</option>
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="filterSize" class="form-label">Tamanho</label>
                                    <select class="form-select" name="filterSize" id="filterSize">
                                        <option value="" selected>Todos</option>
                                        <option value="PP">PP</option>
                                        <option value="P">P</option>
                                        <option value="M">M</option>
                                        <option value="G">G</option>
                                        <option value="GG">GG</option>
                                        <option value="G1">G1</option>
                                    </select>
                                </div>
                            </div>
                            <br>
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="button" class="btn btn-danger" id="generatePdfBtn">
                                <i class="bi bi-filetype-pdf"></i> Gerar PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <?php
        // A conexão já foi incluída acima
        
        $sql = "SELECT * FROM produtos WHERE status = 'disponivel'";
        $result = $conexao->query($sql);

        if ($result->num_rows > 0) {
            $counter = 0;
            echo '<div class="row">'; // Abre a primeira linha
        
            while ($row = $result->fetch_assoc()) {
                
                echo '
                <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden h-100">
                    <img src="../../backend/src/' . $row["imagen"] . '" 
                         class="card-img-top" 
                         alt="' . htmlspecialchars($row["nome"]) . '" 
                         style="object-fit: cover; height: 220px;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">' . htmlspecialchars($row["nome"]) . '</h5>
                        <p class="card-text text-muted mb-1">R$ ' . number_format($row["preco_venda"], 2, ",", ".") . '</p>
                        <small class="text-secondary mb-3">ref #' . $row["id"] . '</small>
                        <div class="mt-auto d-flex justify-content-between">
                        <button 
                            class="btn btn-outline-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#productDetailModal"
                            data-id="' . $row["id"] . '"
                            data-nome="' . htmlspecialchars($row["nome"]) . '"
                            data-preco="' . number_format($row["preco_venda"], 2, ",", ".") . '"
                            data-descricao="' . htmlspecialchars($row["descrição"]) . '"
                            data-img="' . htmlspecialchars($row["imagen"]) . '"
                        >
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-success btn-sm"><i class="bi bi-cart"></i></button>
                        </div>
                    </div>
                    </div>
                </div>';
                
                $counter++;
                // Fecha e abre uma nova linha a cada 4 elementos
                if ($counter % 4 == 0 && $counter < $result->num_rows) {
                    echo '</div>'; // Fecha a linha anterior
                    echo '<div class="row">'; // Abre uma nova linha
                }
            }
            echo '</div>'; // Fecha a última linha
        
        } else {
            echo '<div class="row">';
            echo ' <div class="col-12">';
            echo ' <p class="text-center text-muted">Nenhum produto cadastrado.</p>';
            echo ' </div>';
            echo '</div>';
        }
        ?>

    </main>

    <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="productDetailModalLabel"></h1>
                    <h6 style="margin-left: 20px; margin-top: 10px" id="productDetailRef">ref #0000</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img id="modalProductImage" src="" class="img-fluid rounded" alt="Imagem do produto" />
                        </div>
                        <div class="col-md-6">
                            <h3>Preço: <span id="modalProductPrice"></span></h3>
                            <p id="modalProductDescription" class="mt-3"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Fechar
                    </button>
                    <button type="button" class="btn btn-danger">
                        <i class="bi bi-trash3"></i> Excluir
                    </button>
                    <button type="button" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Editar
                    </button>
                    <button type="button" class="btn btn-success" id="venderBtn">
                        <i class="bi bi-cart-plus"></i> Vender
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="productEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Editar Produto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <form id="editProductForm">
                        <input type="hidden" name="id" id="editId">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nome</label>
                                <input type="text" name="nome" id="editNome" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Preço</label>
                                <input type="number" name="valor_venda" id="editPreco" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Descrição</label>
                                <textarea name="descricao" id="editDescricao" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Imagem (Nome do arquivo, ex: "img.jpg")</label>
                                <input type="text" name="img_url" id="editImg" class="form-control">
                                <div class="text-center mt-3">
                                    <img id="previewImg" src="" class="img-fluid rounded shadow-sm" style="max-height: 250px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-warning" id="saveEditBtn"><i class="bi bi-check2"></i> Salvar Alterações</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="supportModalLabel">
                        <i class="bi bi-info-circle"></i> Informações de Suporte
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>
                        Para qualquer dúvida ou problema, entre em contato conosco através
                        dos canais abaixo.
                    </p>
                    <ul class="list-unstyled">
                        <li>
                            <i class="bi bi-envelope-fill"></i>
                            <strong>E-mail:</strong> suporte@dominio.com.br
                        </li>
                        <li>
                            <i class="bi bi-telephone-fill"></i>
                            <strong>Telefone:</strong> (47) 99999-8888
                        </li>
                        <li>
                            <i class="bi bi-clock-fill"></i>
                            <strong>Horário de Atendimento:</strong> Segunda a Sexta, das
                            08:00 às 18:00.
                        </li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const detailModalEl = document.getElementById("productDetailModal");
            const detailModal = bootstrap.Modal.getOrCreateInstance(detailModalEl);
            const editModal = new bootstrap.Modal(document.getElementById("productEditModal"));
            let currentProduct = {};

            // --- 1. Listener Principal (Abre Modal de Detalhes) ---
            detailModalEl.addEventListener("show.bs.modal", (event) => {
                const button = event.relatedTarget;
                currentProduct = {
                    id: button.getAttribute("data-id"),
                    nome: button.getAttribute("data-nome"),
                    preco: button.getAttribute("data-preco"), // Formato: "1.234,56"
                    descricao: button.getAttribute("data-descricao"),
                    img: button.getAttribute("data-img") // Nome do arquivo, ex: "imagem.jpg"
                };

                // Preenche o modal de detalhes
                document.getElementById("productDetailModalLabel").textContent = currentProduct.nome;
                document.getElementById("productDetailRef").textContent = "ref #" + currentProduct.id;
                document.getElementById("modalProductPrice").textContent = "R$ " + currentProduct.preco;
                document.getElementById("modalProductDescription").textContent = currentProduct.descricao;
                // Corrige o caminho da imagem
                document.getElementById("modalProductImage").src = "../../backend/src/" + currentProduct.img;
            });

            // --- 2. Botão VENDER (do modal de detalhes) ---
            document.querySelector("#productDetailModal #venderBtn").addEventListener("click", () => {
                const nomeCliente = prompt(`Venda de "${currentProduct.nome}" por R$ ${currentProduct.preco}.\n\nDigite o nome do cliente:`, "");

                if (nomeCliente != null) {
                    const formData = new FormData();
                    formData.append('id', currentProduct.id);
                    formData.append('nome', currentProduct.nome);
                    // Converte preço "1.234,56" para "1234.56" (formato numérico)
                    const precoNumerico = currentProduct.preco.replace(/\./g, "").replace(",", ".");
                    formData.append('valor', precoNumerico);
                    formData.append('cliente', nomeCliente);
                    
                    fetch("../../backend/src/vender.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(res => res.text())
                    .then(res => {
                        if (res.trim() === "ok") {
                            alert("Venda registrada com sucesso!");
                            detailModal.hide();
                            setTimeout(() => window.location.reload(), 500);
                        } else {
                            alert("Erro ao registrar venda: " + res);
                        }
                    })
                    .catch(err => {
                        console.error("Erro:", err);
                        alert("Falha na requisição: " + err);
                    });
                }
            });

            // --- 3. Botão EDITAR (do modal de detalhes) ---
            document.querySelector("#productDetailModal .btn-warning").addEventListener("click", () => {
                document.getElementById("editId").value = currentProduct.id;
                document.getElementById("editNome").value = currentProduct.nome;
                // Converte preço "1.234,56" para "1234.56" (para o input[type=number])
                document.getElementById("editPreco").value = currentProduct.preco.replace(/\./g, "").replace(",", ".");
                document.getElementById("editDescricao").value = currentProduct.descricao;
                document.getElementById("editImg").value = currentProduct.img; // Apenas o nome do arquivo
                document.getElementById("previewImg").src = "../../backend/src/" + currentProduct.img; // Caminho completo

                detailModal.hide(); // Esconde o modal de detalhes
                editModal.show(); // Mostra o modal de edição
            });

            // --- 4. Botão EXCLUIR (do modal de detalhes) ---
            document.querySelector("#productDetailModal .btn-danger").addEventListener("click", () => {
                if (confirm("Tem certeza que deseja excluir este produto?")) {
                    fetch("../../backend/src/delete.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded" },
                        body: "id=" + encodeURIComponent(currentProduct.id),
                    })
                    .then(res => res.text())
                    .then(res => {
                        if(res.trim() === 'ok') {
                            alert('Produto excluído com sucesso!');
                            location.reload();
                        } else {
                            alert('Erro ao excluir: ' + res);
                        }
                    });
                }
            });

            // --- 5. Botão SALVAR (do modal de edição) ---
            document.getElementById("saveEditBtn").addEventListener("click", () => {
                const formData = new FormData(document.getElementById("editProductForm"));
                fetch("../../backend/src/update.php", { method: "POST", body: formData })
                .then(res => res.text())
                .then(res => {
                    if (res.trim() === "ok") {
                        alert("Produto atualizado com sucesso!");
                        location.reload();
                    } else {
                        alert("Erro ao atualizar produto: " + res);
                    }
                });
            });

            // --- 6. Preview da Imagem (do modal de edição) ---
            document.getElementById("editImg").addEventListener("input", (e) => {
                // Assume que o input é SÓ o nome do arquivo, e o preview precisa do caminho
                document.getElementById("previewImg").src = "../../backend/src/" + e.target.value;
            });

        }); // Fim do DOMContentLoaded


        // --- 7. Botão Gerar PDF (do modal de exportação) ---
        // (Não precisa estar no DOMContentLoaded)
        document.getElementById("generatePdfBtn").addEventListener("click", () => {
            
            // Lê o rádio de opção
            const selectedOption = document.querySelector('input[name="exportOptions"]:checked').value;
            
            // Lê os filtros do modal
            const category = document.getElementById("filterCategory")?.value || "";
            const gender = document.getElementById("filterGender")?.value || "";
            const size = document.getElementById("filterSize")?.value || "";
            
            // Lê o select da página principal pelo ID correto
            const order = document.getElementById("sortOrderSelect")?.value || "default";

            const params = new URLSearchParams({
                option: selectedOption,
                category,
                gender,
                size,
                order
            });

            // Abre o PDF em nova aba
            window.open("../../backend/src/export_pdf.php?" + params.toString(), "_blank");
        });
    </script>
</body>
</html>