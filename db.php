<?php
 $hostname ="localhost";
 $username ="root";
 $passaword = "";
 $database = "exemplo";

 $conexao = mysqli_connect($hostname,
 $username,$passaword,$database);
 
  if (!$conexao) {
    die("Ocorreu um erro na conexão com o banco!".mysqli_connect_error());
   }
    echo "Sucesso";
 
 

?>