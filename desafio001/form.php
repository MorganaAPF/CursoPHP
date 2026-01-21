<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="form.css">
    <title>Desafio 001</title>
</head>
<body>
    <main>
        <h1>Resultado Final</h1>
        <?php 
            $user = $_GET["number"];
            $previous = $user - 1;
            $next = $user + 1;
            echo "<p>O número escolhido foi <strong>$user</strong>";
            echo "<p>O seu <em>antecessor</em> é $previous";
            echo "<p>O seu <em>sucessor</em> é $next";
        ?>
       <a href="javascript:history.go(-1)"><button>&#x2B05; Voltar</button></a>
    </main>
</body>
</html>