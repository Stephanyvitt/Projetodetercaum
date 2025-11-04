
<?php
require_once "admin/config.inc.php";
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = $_POST["cliente"];
    $cidade = $_POST["cidade"];
    $estado = $_POST["estado"];

    $sql = "INSERT INTO clientes (cliente, cidade, estado)
            VALUES ('$cliente', '$cidade', '$estado')";

    $inserir = mysqli_query($conexao, $sql);

    if ($inserir) {
        $mensagem = "<p style='color: green;'>Cliente cadastrado com sucesso!</p>";
    } else {
        $mensagem = "<p style='color: red;'>Erro ao cadastrar: " . mysqli_error($conexao) . "</p>";
    }
}
?>

<h2>Cadastro de Cliente</h2>
<?= $mensagem ?>
<form method="POST">
    <label>Nome:</label>
    <input type="text" name="cliente" required><br>
    <label>Cidade:</label>
    <input type="text" name="cidade" required><br>
    <label>Estado:</label>
    <input type="text" name="estado"><br><br>
    <input type="submit" value="Cadastrar">
</form>



