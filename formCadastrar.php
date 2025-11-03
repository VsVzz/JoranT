<div class="container">
    <form action="Produto/inserir.php" method="get">
        <fieldset>
            <h1>Cadastrar Produto</h1>

            <!-- Campo de nome  -->
            <input class="form-control mb-3" type="text" placeholder="Nome do Produto" required name="produto" id="">

            <!-- Campo de preco e quantidade -->
            <input class="form-control mb-3" type="number" placeholder="Preço do Produto" required name="preco" id="">
            <input class="form-control mb-3" type="number" placeholder="Quantidade do Produto" required name="quantidade" id="">
            
            <!-- Botão de enviar os dados -->
            <input class="form-control mb-3 btn btn-primary" type="submit" value="Cadastrar">
        </fieldset>
    </form>
</div>