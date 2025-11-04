
<?php
$conexao = mysqli_connect("localhost", "root", "", "projetodetercaum_db");

if(!$conexao){
    die("Erro na conexão: " . mysqli_connect_error());
}

?> 
