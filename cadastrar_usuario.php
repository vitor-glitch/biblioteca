<?php
include("conexao.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $tipo = $_POST['tipo'];

    $sql = "INSERT INTO usuarios (nome, email, senha, tipo)
            VALUES ('$nome', '$email', '$senha', '$tipo')";

    mysqli_query($conn, $sql);

    echo "Usuário cadastrado!";
}
?>

<h2>Cadastrar Usuário</h2>

<form method="POST">
    Nome: <input type="text" name="nome"><br>
    Email: <input type="text" name="email"><br>
    Senha: <input type="password" name="senha"><br>

    Tipo:
    <select name="tipo">
        <option value="leitor">Leitor</option>
        <option value="bibliotecario">Bibliotecário</option>
    </select><br>

    <button type="submit">Cadastrar</button>
</form>