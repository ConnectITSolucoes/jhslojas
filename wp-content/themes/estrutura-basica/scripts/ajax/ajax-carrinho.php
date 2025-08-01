<?php

// Pega os parâmetros passados
$id  = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
$qtd = filter_input(INPUT_POST, 'qtd', FILTER_SANITIZE_NUMBER_INT);

session_start();

foreach (@$_SESSION['carrinho'] as $i => $item) {
    if (@$_SESSION['carrinho'][$i]['id'] == $id) {
        @$_SESSION['carrinho'][$i]['qtd'] = $qtd;
        break;
    }
}
