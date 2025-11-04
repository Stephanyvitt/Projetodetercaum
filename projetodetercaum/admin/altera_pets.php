<?php
include("conexao.php");

// Verifica se veio o ID do pet na URL (?id=)
if (!isset($_GET['id'])) {
    echo "<h3>Pet não especificado!</h3>";
    exit;
}

$id_pet = $_GET['id'];

// Busca as informações atuais do pet
$sql = "SELECT * FROM pets WHERE id = '$id_pet'";
$resultado = mysqli_query($conexao, $sql);

if (mysqli_num_rows($resultado) == 0) {
    echo "<h3>Pet não encontrado!</h3>";
    exit;
}

$pet = mysqli_fetch_assoc($resultado);

// Atualiza os dados se o formulário for enviado
if (isset($_POST['atualizar'])) {
    $nome_pet = $_POST['nome_pet'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $idade = $_POST['idade'];
    $id_cliente = $_POST['id_cliente'];

    $sql_update = "UPDATE pets 
                   SET nome_pet = '$nome_pet', 
                       especie = '$especie', 
                       raca = '$raca', 
                       idade = '$idade',
                       id_cliente = '$id_cliente'
                   WHERE id = '$id_pet'";

    if (mysqli_query($conexao, $sql_update)) {
        echo "<h3>✅ Pet atualizado com sucesso!</h3>";
        echo "<a href='?pg=pets_admin'>Voltar à lista de pets</a>";
        exit;
    } else {
        echo "<h3>❌ Erro ao atualizar: " . mysqli_error($conexao) . "</h3>";
    }
}

// Pega os clientes pra mostrar no select
$clientes = mysqli_query($conexao, "SELECT * FROM clientes");
?>

<h2>Alterar Informações do Pet</h2>

<form method="POST">
    Nome do Pet: 
    <input type="text" name="nome_pet" value="<?= $pet['nome_pet'] ?>" required><br>

    Espécie: 
    <input type="text" name="especie" value="<?= $pet['especie'] ?>"><br>

    Raça: 
    <input type="text" name="raca" value="<?= $pet['raca'] ?>"><br>

    Idade: 
    <input type="number" name="idade" value="<?= $pet['idade'] ?>"><br>

    Dono:
    <select name="id_cliente" required>
        <option value="">Selecione o dono</option>
        <?php while ($c = mysqli_fetch_assoc($clientes)) { ?>
            <option value="<?= $c['id'] ?>" 
                <?= ($c['id'] == $pet['id_cliente']) ? 'selected' : '' ?>>
                <?= $c['cliente'] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit" name="atualizar">Salvar Alterações</button>
</form>
