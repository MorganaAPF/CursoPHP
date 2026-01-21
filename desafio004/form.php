<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="form.css">
    <title>Desafio 004</title>
</head>
<body>
    <main>
        <h1>Analisador de Número Real</h1>
        <?php
            $user = $_GET["number"];
            $int = (integer) ($user);
            $float = $user - $int;
            $f_user = number_format($user, 3, ',', '.');
            $f_int = number_format($int, 0, ',', '.');
            $f_float = number_format($float, 3, ',', '.');
            echo "<p>Analisando o número <strong>$f_user</strong> informado pelo usuário:</p>";
            echo "<ul><li>A parte inteira do número é <strong>$f_int</strong></li></ul>";
            echo "<ul><li>A parte fracionária do número é <strong>$f_float</strong></li></ul>";
        ?>
        <a href="javascript:history.go(-1)"><button>Voltar</button></a>
    </main>
</body>
</html>