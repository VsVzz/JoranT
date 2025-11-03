<?php 

    include "conexao.php";

    if(isset($_GET['id'])){

        $id = $_GET['id'];

        $select = "SELECT * FROM produtos WHERE id = $id";

        $result = $conn->query($select);

        $produto = $result->fetch_object();
    }

?>
<div class="container">
    <form action="Produto/atualizar.php" method="get">
        <fieldset>
            <h1>Atualizar Produto</h1>

            <!-- Campo invisível do id -->

            <input type="hidden" name="id" value="<?= $produto->id ?>">

            <!-- Campo do produto -->
            <input class="form-control mb-3" type="text" required 
            placeholder="Nome do produto"  
            value="<?= $produto->produto ?>"
            name="produto" id="">

            <!-- Campo do preco -->
            <input class="form-control mb-3" type="number" required
            placeholder="Insira o preco do produto"  
            value="<?= $produto->preco ?>" 
            name="preco" id="">
            
            <!-- Campo de Quantidade -->
            <input class="form-control mb-3" type="number" required
            placeholder="Insira a quantidade do produto"
            value="<?= $produto->quantidade ?>" 
            name="quantidade" id="">

            <!-- Botão de enviar os dados -->
            <input class="form-control mb-3 btn btn-primary" type="submit" 
            value="Atualizar">
        </fieldset>
    </form>
</div>