<?php 
    include '../conexao.php';

    $id = $_GET['id'];
    $produto = $_GET['produto'];
    $preco = $_GET['preco'];
    $quantidade = $_GET['quantidade'];
    $update = "UPDATE produtos SET produto ='$produto', preco = $preco, quantidade = $quantidade WHERE id = $id";
    $result = $conn->query($update);

    if($result === true){
        echo "<h1>Produto atualizado com sucesso !</h1>";
    }else{
        echo "<h1>Erro ao atualizar !</h1>";
    }

?>

<a href="../index.php?pagina=listar">voltar</a>