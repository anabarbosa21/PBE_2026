<!DOCTYPE html>
<html>
<head>
    <title>Carrinho de Compras</title>
</head>
<body>

    <h1>Carrinho de Compras</h1>

    <h2>Dados do Cliente</h2>

    <form action="logica.php" method="POST">

        Nome:<br>
        <input type="text" name="cliente" required><br><br>


        <h2>Produto 1</h2>

        Nome do produto:<br>
        <input type="text" name="produto1" required><br><br>

        Preço:<br>
        <input type="number" name="preco1" step="0.01" required><br><br>

        Quantidade:<br>
        <input type="number" name="quantidade1" required><br><br>


        <h2>Produto 2</h2>

        Nome do produto:<br>
        <input type="text" name="produto2" required><br><br>

        Preço:<br>
        <input type="number" name="preco2" step="0.01" required><br><br>

        Quantidade:<br>
        <input type="number" name="quantidade2" required><br><br>


        <h2>Produto 3</h2>

        Nome do produto:<br>
        <input type="text" name="produto3" required><br><br>

        Preço:<br>
        <input type="number" name="preco3" step="0.01" required><br><br>

        Quantidade:<br>
        <input type="number" name="quantidade3" required><br><br>


        <button type="submit">Finalizar Compra</button>

    </form>

</body>
</html>