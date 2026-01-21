<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="form.css">
    <title>Desafio 003</title>
</head>
<body>
    <main>
        <h1>Conversor de moedas v1.0</h1>
        <?php 
            bcscale(2);
            $reais = $_GET['money']; 
            $dolars = bcdiv($reais, 5.59);
            $padrao = numfmt_create("pt_BR", NumberFormatter::CURRENCY);
            echo "<p>Seus " . numfmt_format_currency($padrao, $reais, "BRL") . " equivalem a <strong>" . numfmt_format_currency($padrao, $dolars, "USD") . "</strong></p>";
        ?>
        <p><strong>Cotação fixa de R$5,59</strong> informada diretamente no código.</p>
        <button onclick="javascript:history.go(-1)">Voltar</button>
    </main>
</body>
</html>