<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "projetodetercaum_db";

// Criar conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

// Verificar conexão
if (!$conexao) {
    die("Falha na conexão: " . mysqli_connect_error());
}
?>
