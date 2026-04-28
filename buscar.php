<?php
include("conexao.php");

$busca = $_GET['busca'];

$sql = "SELECT * FROM livros 
        WHERE nome LIKE '%$busca%' 
        OR autor LIKE '%$busca%'";

$resultado = mysqli_query($conn, $sql);

while($livro = mysqli_fetch_assoc($resultado)){
    echo $livro['nome'] . " - " . $livro['autor'];

    echo "<br>";

    echo "<a href='deletar_livro.php?id=".$livro['id']."'>Deletar</a><br><br>";
}
?>