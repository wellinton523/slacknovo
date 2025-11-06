<?php

include '../config/config.php';

if(isset($_GET['table'])){
    
    $table = strval($_GET['table']);

    if($table == "venda"){
        $id = intval($_GET['id']);
        $page = strval($_GET['page']);
        

        $sql = "DELETE FROM $table WHERE id = $id";
        
        $stmt = $conexao -> prepare($sql);

        if($stmt === false){
            header("Location: " . $table . ".php?status=erro");
            exit();
        }


        if($stmt -> execute()){
            header("Location: ../../frontend/pages/". $page .".php?msg=sucesso");
        }


        $sql_change = 'UPDATE Produtos SET status = "disponivel"  WHERE id = ?';

        $stmt_change = $conexao->prepare($sql_change);

        $stmt_change->bind_param("i", $id);

        $stmt_change->execute();
    
        $stmt = $conexao -> prepare($sql);


        $stmt ->close();
        $conexao ->close();
    }

    $id = intval($_GET['id']);
    $page = strval($_GET['page']);
    

    $sql = "DELETE FROM $table WHERE id = $id";
    
    $stmt = $conexao -> prepare($sql);

    if($stmt === false){
        header("Location: " . $table . ".php?status=erro");
        exit();
    }


    if($stmt -> execute()){
        header("Location: ../../frontend/pages/". $page .".php?msg=sucesso");
    }

    $stmt ->close();
    $conexao ->close();
}else{

    $id = intval($_POST['id']);

    $sql = "DELETE FROM Produtos WHERE id = $id";
    
    $stmt = $conexao -> prepare($sql);

    if($stmt === false){
        header("Location: produtos.php?status=erro");
        exit();
    }


    if($stmt -> execute()){
        header("Location: produtos.php?status=sucesso");
    }else{
        header("Location: produtos.php?status=erro");
    }

    $stmt ->close();
    $conexao ->close();
}

exite();

?>