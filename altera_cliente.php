<?php
  /*1- realizando a conexao com o banco de dados(local,usuario,
   senha,nomeBanco)*/
 // $con=mysqli_connect("localhost","root","","bd_projeto");
   include "conexao.php";


  /*2- pegando os dados vindos do formulario e armazenando em variaveis */
  $id=$_POST["id"];
  $nome=$_POST["nome"];
  $rg=$_POST["rg"];
  $cpf=$_POST["cpf"];
  $email=$_POST["email"];


  /*3- criando o comando sql para alteracao do registro */
  $comandoSql="update  tb_cliente set
  nome_cliente='$nome',rg_cliente='$rg',cpf_cliente='$cpf',email_cliente='$email'
  where id_cliente='$id'"; 
   
  /*4- executando o comando sql */
  $resultado=mysqli_query($con,$comandoSql);

  /*5- verificando se o comando sql foi executado */
  if($resultado==true){
  	echo "Alterado com sucesso";
  }else{
   echo "Erro na alteração";

 }

   echo "<br> <a href='lista_cliente.php'>Listar Cliente </a>";

?>