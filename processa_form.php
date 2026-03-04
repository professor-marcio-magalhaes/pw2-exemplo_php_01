<?php 

$nome = $_REQUEST['nome'];
echo "Bem vindo " . $nome;
echo "Você será redirecionado em 5 segundos";
header("Refresh: 5; url=index.php");

?>