<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do processamento</title>
</head>
<body>
    <h1>Resultado do processamento</h1>
    <?php 
        $nome = $_GET["nome"] ?? "Sem nome";
        $sobrenome = $_GET["sobrenome"] ?? "Sem sobrenome";
        echo "<p>É um prazer te conhecer, <strong>$nome $sobrenome</strong></p>";
    ?>
    <p><a href="javascript:history.go(-1)">Voltar para a página anterior</a></p>
</body>
</html>