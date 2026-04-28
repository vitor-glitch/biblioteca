<?php
session_start();

if($_SESSION['tipo'] != 'bibliotecario'){
    die("Acesso negado");
}
?>

<h1>Painel do Bibliotecário</h1>

<a href="cadastrar_livro.php">Cadastrar Livro</a><br>
<a href="cadastrar_cliente.php">Cadastrar Cliente</a><br>

<form action="buscar.php" method="GET">
    Buscar livro: <input type="text" name="busca">
    <button type="submit">Buscar</button>
</form>