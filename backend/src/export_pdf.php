<?php
// Para depuração (remover em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../config/config.php";
require_once __DIR__ . "/../../vendor/autoload.php";

use Dompdf\Dompdf;

// Parâmetros recebidos
$option = $_GET['option'] ?? 'all';
$category = $_GET['category'] ?? ''; // Você não estava usando isso na SQL
$gender = $_GET['gender'] ?? '';
$size = $_GET['size'] ?? '';
$order = $_GET['order'] ?? 'default';

// --- SQL SEGURA COM PREPARED STATEMENTS ---

// Monta SQL básico
$sql = "SELECT * FROM produtos WHERE 1=1";
$params = []; // Array para guardar os parâmetros
$types = "";   // String para os tipos de parâmetros (s = string, i = integer, etc.)

// Se o usuário escolheu exportar filtrado
if ($option === 'filtered') {
    if ($gender && $gender !== 'Selecione...') {
        $sql .= " AND genero = ?"; // Placeholder
        $types .= "s";
        $params[] = $gender;
    }
    if ($size && $size !== 'Selecione...') {
        $sql .= " AND tamanho = ?"; // Placeholder
        $types .= "s";
        $params[] = $size;
    }
     if ($category && $category !== 'Selecione...') {
        $sql .= " AND categoria_id = ?";
        $types .= "i"; // Supondo que ID é integer
        $params[] = $category;
    }
}

// Ordenação (seguro, pois $order vem de um switch)
switch ($order) {
    case 'price_asc': $sql .= " ORDER BY preco_venda ASC"; break;
    case 'price_desc': $sql .= " ORDER BY preco_venda DESC"; break;
    case 'name_asc': $sql .= " ORDER BY nome ASC"; break;
    case 'name_desc': $sql .= " ORDER BY nome DESC"; break;
    default: $sql .= " ORDER BY id DESC";
}

// Prepara e executa a consulta
$stmt = $conexao->prepare($sql);

if (!$stmt) {
    die("Erro ao preparar a consulta: " . $conexao->error);
}

// Binda os parâmetros se houver algum
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Erro ao executar a consulta: " . $stmt->error);
}

// --- GERAÇÃO DO HTML E PDF ---

$html = "
<meta charset='UTF-8'>
<h2 style='text-align:center;'>Relatório de Produtos</h2>
<table border='1' cellspacing='0' cellpadding='8' width='100%'>
<thead>
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Preço</th>
    <th>Categoria</th>
    <th>Genero</th>
    <th>Tamanho</th>
    <th>Descrição</th>
</tr>
</thead>
<tbody>";

if ($result->num_rows === 0) {
    $html .= "<tr><td colspan='4' style='text-align:center;'>Nenhum produto encontrado.</td></tr>";
} else {
    while ($row = $result->fetch_assoc()) {

        $cat = $row['preco_venda'];
        $mat = $row['id_material'];

        $sql_categoria = "SELECT * FROM categorias WHERE id = $cat";

        $resultado_cat = $conexao->query($sql_categoria);

        $linha_cat = $resultado_cat->fetch_assoc();

        $html .= "
        <tr>
            <td>{$row['id']}</td>
            <td>" . htmlspecialchars($row['nome']) . "</td>
            <td>R$ " . number_format($row['preco_venda'], 2, ',', '.') . "</td>
            <td>" . htmlspecialchars($linha_cat['nome']) . "</td>
            <td>" . htmlspecialchars($row['genero']) . "</td>
            <td>" . htmlspecialchars($row['tamanho']) . "</td>
            <td>" . htmlspecialchars($row['descrição']) . "</td>
        </tr>";
    }
}

$html .= "</tbody></table>";

// Garante que nenhum erro/saída anterior atrapalhe
if (ob_get_contents()) {
    ob_end_clean();
}

$dompdf = new Dompdf();
$dompdf->loadHtml($html, 'UTF-8'); // Adiciona UTF-8 para acentos
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("relatorio_produtos.pdf", ["Attachment" => false]);

$stmt->close();
$conexao->close();