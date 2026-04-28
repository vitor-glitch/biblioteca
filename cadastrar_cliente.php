<?php
session_start();
include("conexao.php");

if($_SESSION['tipo'] != 'bibliotecario'){
    die("Acesso negado");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = $_POST['nome'];
    $endereco = $_POST['endereco'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $telefone = $_POST['telefone'];
    $status = $_POST['status'];

    $sql = "INSERT INTO clientes
    (nome, endereco, cidade, estado, telefone, status)
    VALUES ('$nome', '$endereco', '$cidade', '$estado', '$telefone', '$status')";

    mysqli_query($conn, $sql);

    echo "Cliente cadastrado com sucesso!";
}
?>

<h2>Cadastrar Cliente</h2>

<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Endereço: <input type="text" name="endereco"><br>
    Cidade: <input type="text" name="cidade"><br>
    Estado: <input type="text" name="estado"><br>
    Telefone: <input type="text" name="telefone"><br>
    Status: <input type="text" name="status"><br>

    <button type="submit">Cadastrar</button>
</form>