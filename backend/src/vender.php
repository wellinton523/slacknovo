<?php
require_once '../config/config.php';

if (!isset($_POST["id"])) {
    echo "erro: ID do produto não informado";
    exit;
}

$id = intval($_POST["id"]);

$sql_select = "SELECT * FROM Produtos WHERE id = ?";
$stmt_select = $conexao->prepare($sql_select);

if ($stmt_select === false) {
    echo "erro: Falha ao preparar busca: " . $conexao->error;
    exit;
}

$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows == 0) {
    echo "erro: Produto com ID $id não encontrado";
    $stmt_select->close();
    exit;
}

$sql_change = 'UPDATE Produtos SET status = "vendido"  WHERE id = ?';

$stmt_change = $conexao->prepare($sql_change);

$stmt_change->bind_param("i", $id);

$stmt_change->execute();

$produto = $result->fetch_assoc();
$nome_real = $produto["nome"];
$valor_real = $produto["preco_venda"];
$comprador = $_POST["cliente"];

if ($comprador == null){
  echo "erro: Produto com ID $comprador não encontrado";
}

$stmt_select->close();

$sql_venda = "
INSERT INTO venda (nome, id_produto, valor_unitario, valor_venda_total, data_hora, comprador) 
VALUES (?, ?, ?, ?, NOW(), ?)";

$stmt_venda = $conexao->prepare($sql_venda);

if ($stmt_venda === false) {
    echo "erro: Falha ao preparar inserção: " . $conexao->error;
    exit;
}

$stmt_venda->bind_param("sidds", $nome_real, $id, $valor_real, $valor_real, $comprador );


if ($stmt_venda->execute()) {
    echo "ok";
} else {
    echo "erro: " . $stmt_venda->error;
}

$stmt_venda->close();
$conexao->close();

?>