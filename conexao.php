<?php
$conn = mysqli_connect("localhost", "root", "", "biblioteca");

if(!$conn){
    die("Erro na conexão: " . mysqli_connect_error());
}
?>