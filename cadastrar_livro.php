<?php
session_start();
include("conexao.php");

// só bibliotecário pode cadastrar
if($_SESSION['tipo'] != 'bibliotecario'){
    die("Acesso negado");
}

// se clicou no botão
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = $_POST['nome'];
    $autor = $_POST['autor'];
    $ano = $_POST['ano'];
    $genero = $_POST['genero'];
    $editora = $_POST['editora'];
    $paginas = $_POST['paginas'];
    $status = $_POST['status'];

    $sql = "INSERT INTO livros 
    (nome, autor, ano, genero, editora, paginas, status)
    VALUES ('$nome', '$autor', '$ano', '$genero', '$editora', '$paginas', '$status')";

    mysqli_query($conn, $sql);

    echo "Livro cadastrado com sucesso!";
}
?>

<h2>Cadastrar Livro</h2>

<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Autor: <input type="text" name="autor"><br>
    Ano: <input type="number" name="ano"><br>
    Gênero: <input type="text" name="genero"><br>
    Editora: <input type="text" name="editora"><br>
    Páginas: <input type="number" name="paginas"><br>
    Status: <input type="text" name="status"><br>

    <button type="submit">Cadastrar</button>
</form>