<?php
include '../config/config.php';

if(isset($_POST['table'])) {

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $table = $_POST['table'];

    $stmt = $conexao->prepare("UPDATE $table SET nome = ? WHERE id = ?");
    $stmt->bind_param("si", $nome, $id);

    if($stmt->execute()) {
        exit();
    } else {
        echo "Erro ao atualizar: " . $conexao->error;
    }
} else {
    
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $valor_venda = $_POST['valor_venda'];
    $img_url = $_POST['img_url'] ?? '';

    $sql = "UPDATE produtos SET nome = ?, descrição = ?, preco_venda = ?, imagen = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssdsi", $nome, $descricao, $valor_venda, $img_url, $id);

    echo $stmt->execute() ? "ok": "erro";
    $stmt->close();
    

}

?>