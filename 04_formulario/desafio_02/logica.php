<?php

$cliente = $_POST['cliente'];

$produtos = [

    [
        "nome" => $_POST['produto1'],
        "preco" => $_POST['preco1'],
        "quantidade" => $_POST['quantidade1']
    ],

    [
        "nome" => $_POST['produto2'],
        "preco" => $_POST['preco2'],
        "quantidade" => $_POST['quantidade2']
    ],

    [
        "nome" => $_POST['produto3'],
        "preco" => $_POST['preco3'],
        "quantidade" => $_POST['quantidade3']
    ]

];

$total = 0;

echo "<h1>Resumo da Compra</h1>";

echo "Cliente: " . $cliente . "<br><br>";

echo "<table border='1'>";

echo "<tr>
<th>Produto</th>
<th>Preço</th>
<th>Quantidade</th>
<th>Subtotal</th>
</tr>";

foreach ($produtos as $produto) {

    $subtotal = $produto['preco'] * $produto['quantidade'];

    $total = $total + $subtotal;

    echo "<tr>";

    echo "<td>" . $produto['nome'] . "</td>";

    echo "<td>R$ " . number_format($produto['preco'], 2, ',', '.') . "</td>";

    echo "<td>" . $produto['quantidade'] . "</td>";

    echo "<td>R$ " . number_format($subtotal, 2, ',', '.') . "</td>";

    echo "</tr>";

}

echo "</table>";

echo "<br> Total da compra: R$ " . number_format($total, 2, ',', '.');

if ($total > 500) {

    $desconto = $total * 0.10;

    $final = $total - $desconto;

    echo "<br><br>Parabéns! Você recebeu 10% de desconto!";

} else {

    $desconto = 0;

    $final = $total;

    echo "<br><br>Você não recebeu desconto.";

}

echo "<br>Desconto: R$ " . number_format($desconto, 2, ',', '.');

echo "<br><br>Valor final: R$ " . number_format($final, 2, ',', '.');

?>