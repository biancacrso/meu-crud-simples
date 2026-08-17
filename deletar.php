<?php

require_once "ProdutoDAO.php";

if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
    $dao = new ProdutoDAO();
    $dao->excluir($_GET["id"]);
}

header("Location: index.php?mensagem=Produto excluído com sucesso!");
exit;
