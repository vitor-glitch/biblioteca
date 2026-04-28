<?php
session_start();
include("conexao.php");

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $user = mysqli_fetch_assoc($result);

    $_SESSION['tipo'] = $user['tipo'];

    if($user['tipo'] == 'bibliotecario'){
        header("Location: admin.php");
    } else {
        header("Location: leitor.php");
    }
}else{
    echo "Login inválido";
}
?>