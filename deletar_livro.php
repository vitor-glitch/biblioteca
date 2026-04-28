<?php
session_start();
include("conexao.php");

if($_SESSION['tipo'] == 'bibliotecario'){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM livros WHERE id=$id");

    echo "Livro deletado!";
}else{
    echo "Você não tem permissão!";
}
?>