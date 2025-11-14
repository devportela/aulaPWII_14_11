<?php

require 'config.php';


?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Meu Banco</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<h1>Banco XYZ</h1>
<h3>Correntista</h3>
Titular: <?php echo $dados['titular'];?> <br>
Agencia: <?php echo $dados['conta'];?> <br>
Saldo: <?php echo $dados['saldo'];?>

<a href="sair.php"></a> <br>
<hr>
<h3>Movimentação/Extrato</h3>
<a href="ad_transacao.php">Adicionar Transação</a> <br> <br>
       
</body>
</html>
