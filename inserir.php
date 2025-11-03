<?php 
    include '../conexao.php';

    $produto = $_GET['produto'];
    $preco = $_GET['preco'];
    $quantidade = $_GET['quantidade'];
    $insert = "INSERT INTO produtos VALUES('','{$produto}','{$preco}',{'$quantidade'})";
    $result = $conn->query($insert);

    if($result === true){
        echo "<h1>Produto adicionado com sucesso !</h1>";
    }else{
        echo "<h1>Erro ao adicionar !</h1>";
    }

?>

<a href="../index.php?pagina=listar">voltar</a>