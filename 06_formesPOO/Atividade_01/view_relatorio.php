<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório</title>
</head>
<body>

<h1>Produto Cadastrado</h1>

<p>Nome: <?= $produto->getNome() ?></p>
<p>Quantidade: <?= $produto->getQuantidade() ?></p>
<p>Preço: R$ <?= number_format($produto->getPreco(), 2, ',', '.') ?></p>
<p>Total: R$ <?= number_format($produto->calcularTotal(), 2, ',', '.') ?></p>
<p>Desconto: R$ <?= number_format($produto->calcularDesconto(), 2, ',', '.') ?></p>
<p>Total com desconto: R$ <?= number_format($produto->calcularTotalComDesconto(), 2, ',', '.') ?></p>
<p>Estoque: <?= $produto->verificarEstoque() ?></p>

<?php if($produto->calcularDesconto() > 0) {
    echo "Parabéns! Você ganhou 10% de desconto.";
} else {
    echo "Dica: comprando 10 unidades ou mais você ganha 10% de desconto.";
} ?>

<br><br>
<a href="view.php">Cadastrar outro</a>

</body>
</html>
