<?php
   /*1- realizando a conexao com o banco de dados(local,usuario,
   senha,nomeBanco)*/
  
  include "conexao.php";

  /*2- pegando o valor vindo da url */
  $id_cliente=$_GET["id"];
  

   /*3- criando o comando sql para exclusao  do registros*/
  $comandoSql="delete from tb_cliente where id_cliente='$id_cliente'";

  /*4- executando o comando sql */
  $resultado=mysqli_query($con,$comandoSql);

  /*5- verificando se o comando sql foi executado */
  if($resultado==true){
 	echo "Excluido com sucesso";
  }else{
    echo "Erro na exclusao";

  }

 echo "<br> <a href='lista_cliente.php'>Listar Cliente </a>";
 echo "<br> <a href='lista_clientePDO.php'>Listar Cliente PDO</a>";
?>