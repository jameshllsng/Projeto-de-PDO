<?php
   /*1- realizando a conexao com o banco de dados(local,usuario,
   senha,nomeBanco)*/
 
   include "conexaoPDO.php";

  /*2- pegando o valor vindo da url */
  $id_cliente=$_GET["id"];
  

   /*3- criando o comando sql para exclusao  do registros*/
  $stmt = $con->prepare("DELETE FROM tb_cliente WHERE id_cliente = ?");
  $stmt->bindParam(1, $id_cliente);
  
   /*4- executando o comando sql */
    $stmt->execute();

  /*5- verificando se o comando sql foi executado */
    if( $stmt->rowCount() > 0 ) {
     echo "Excluido com sucesso";
  } else {
   echo "Erro na exclusao" ;
  }

 echo "<br> <a href='lista_cliente.php'>Listar Cliente </a>";
 echo "<br> <a href='lista_clientePDO.php'>Listar Cliente PDO </a>";
?>