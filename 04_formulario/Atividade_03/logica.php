<?php

$numero1 = $_POST['numero1'];
$numero2 = $_POST['numero2'];
$resultado = 0;

$operacao = $_POST['operacao'];

if ($operacao == "soma") {

    $resultado = $numero1 + $numero2;
    echo "Operação: Soma entre $numero1 e $numero2<br>";
    
} elseif ($operacao == "subtracao") {

    $resultado = $numero1 - $numero2;
    echo "Operação: Subtração entre $numero1 e $numero2<br>";

} elseif ($operacao == "multiplicacao") {

    $resultado = $numero1 * $numero2;
    echo "Operação: Multiplicação entre $numero1 e $numero2<br>";

} elseif ($operacao == "divisao") {

    if ($numero2 == 0) {
        echo "Erro: divisão por zero!";
        exit;
    }

    $resultado = $numero1 / $numero2;
    echo "Operação: Divisão entre $numero1 e $numero2<br>";

}

echo "Resultado: " . $resultado;

?>