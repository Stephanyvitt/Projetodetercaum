<?php

    require "conexao.php";

    echo "<h2>Lista de Pets</h2>";

    $sql = "SELECT * FROM pets";
    $resultado = mysqli_query($conexao, $sql);

    while($dados = mysqli_fetch_array($resultado)){
        echo "Id: ".$dados['id']." | ";
        echo "Nome: ".$dados['nome_pet']." | ";
        echo "Espécie: ".$dados['especie']." | ";
        echo "Raça: ".$dados['raca']." | ";
        echo "Idade: ".$dados['idade']." | ";
        echo "Cliente: ".$dados['id_cliente']." | ";
        echo " | <a href='?pg=altera_pets&id=$dados[id]'>Alterar</a>";
        echo " | <a href='?pg=excluir_pets&id=$dados[id]'>Excluir</a>";
        echo "<hr>";
    }