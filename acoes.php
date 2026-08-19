<?php
  require_once "db.php";
  function selecionarTabela($tabela){

     global $conexao;
     $sql = "SELECT * FROM $tabela";
     $rasultado = mysqli_query($conexao,$sql);
     return $rasultado;
     
  }
    
  

?>
