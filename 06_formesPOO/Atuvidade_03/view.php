<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Holerite</title>
</head>
<body>

    <h1>Gerar Holerite</h1>

    <form action="logica.php" method="POST">

        Nome:
        <input type="text" name="nome" required>
        <br><br>

        Cargo:
        <select name="cargo" required>
            <option value="">Selecione</option>
            <option value="2200">Auxiliar</option>
            <option value="3520">Técnico</option>
            <option value="5500">Analista</option>
        </select>
        <br><br>

        Horas extras:
        <input type="number" name="horas" min="0" required>
        <br><br>

        Vale-transporte:
        <input type="radio" name="vale" value="Sim" required> Sim

        <input type="radio" name="vale" value="Não" required> Não
        <br><br>

        <button type="submit">Gerar Holerite</button>

    </form>

</body>
</html>
