<!DOCTYPE html>
<html>
<head>
    <title>Calculadora</title>
</head>
<body>

    <h1>Calculadora</h1>

    <form action="logica.php" method="POST">

        Primeiro Número:<br>
        <input type="number" name="numero1" required><br><br>

        Segundo Número:<br>
        <input type="number" name="numero2" required><br><br>

        Operação:<br>

        <select name="operacao">
            <option value="soma">Soma (+)</option>
            <option value="subtracao">Subtração (-)</option>
            <option value="multiplicacao">Multiplicação (*)</option>
            <option value="divisao">Divisão (/)</option>
        </select>

        <br><br>

        <button type="submit">Calcular</button>

    </form>

</body>
</html>