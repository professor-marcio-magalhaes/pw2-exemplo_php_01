<?php
// 1. Incluindo o módulo de cabeçalho
include('cabecalho.php');

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Minha Primeira Página PHP</title>
</head>
<body style="background-color: <?php echo $corFundo; ?>; font-family: sans-serif;">

    <h2>Bem vindo!</h2>
    
    <p>Hoje é dia <?php echo date("d/m/Y"); ?>.</p>
    <p></p>

    <?php 
        // Rodapé simples direto no PHP
        echo "<footer><small>Desenvolvido na aula de Programação Web II</small></footer>"; 
    ?>
</body>
</html>