<?php

include '../config/config.php';

$table = $_POST['table'];
$nome = $_POST['nome'];

$sql = "INSERT INTO $table (nome) VALUES (?)";
$stmt = $conexao->prepare($sql);
$stmt -> bind_param("s", $nome);

if($stmt->execute()){
    
}else{
    echo "erro ao cadastrar categoria" . $conexao->error;

}

$stmt->close();
$conexao->close();

?>