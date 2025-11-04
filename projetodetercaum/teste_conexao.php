<?php
// Conexão com o servidor MySQL
$conexao = mysqli_connect("localhost", "root", "", "projetodetercaum_db");

// Verifica se deu certo
if (!$conexao) {
    die("❌ Erro ao conectar: " . mysqli_connect_error());
} else {
    echo "✅ Conexão bem-sucedida com o banco de dados!";
}
?>
