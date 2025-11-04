<?php

include_once "topo.php";
include_once "menu.php";

// Área de conteúdo
if (empty($_SERVER["QUERY_STRING"])) {
    $var = "conteudos";
    include_once "$var.php";
} else {
    $pg = $_GET['pg'];
    $pg = str_replace("-", "_", $pg);
    if (file_exists("$pg.php")) {
        include "$pg.php";
    } else {
        include "admin/$pg.php";

}
}

include_once "rodape.php";
?>
