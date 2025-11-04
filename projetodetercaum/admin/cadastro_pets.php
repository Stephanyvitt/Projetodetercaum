<?php
include("conexao.php");

if (isset($_POST['cadastrar'])) {
    $nome_pet = $_POST['nome_pet'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $idade = $_POST['idade'];
    $id_cliente = $_POST['id_cliente'];

    $sql = "INSERT INTO pets (nome_pet, especie, raca, idade, id_cliente)
            VALUES ('$nome_pet', '$especie', '$raca', '$idade', '$id_cliente')";

    if (mysqli_query($conexao, $sql)) {
        echo "<br> Pet cadastrado com sucesso!";
    } else {
        echo "Erro: " . mysqli_error($conexao);
    }
}

// Pega os clientes pra listar no select
$clientes = mysqli_query($conexao, "SELECT * FROM clientes");
?>

<form method="POST">
    <h2>Cadastro de Pets</h2>
    Nome do Pet: <input type="text" name="nome_pet" required><br>
    Espécie: <input type="text" name="especie"><br>
    Raça: <input type="text" name="raca"><br>
    Idade: <input type="number" name="idade"><br>

    Cliente:
    <select name="id_cliente" required>
        <option value="">Selecione o dono</option>
        <?php while ($c = mysqli_fetch_assoc($clientes)) { ?>
            <option value="<?= $c['id'] ?>"><?= $c['cliente'] ?></option>
        <?php } ?>
    </select><br>

    <button type="submit" name="cadastrar">Cadastrar</button>
</form>


