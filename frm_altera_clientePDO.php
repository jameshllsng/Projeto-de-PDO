<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Alteração de Cliente PDO</title>
	
</head>
<body>
   <?php
    /*1- realizando a conexao com o banco de dados(local,usuario,
     senha,nomeBanco)*/
    
   include "conexaoPDO.php";

   /*2- pegando o valor vindo da url */
    $id_cliente=$_GET["id"];

   /*3- criando o comando sql para selecionar o registro a ser alterado*/
 
    $rs=$con->query("select * from tb_cliente where id_cliente=$id_cliente");
    $rs->bindParam(1,$id_cliente);
       
   /*4- pegando os dados da consulta criada */   
  
     $dados=$rs->fetch(PDO::FETCH_OBJ);
      
       $nome= $dados->nome_cliente;
       $rg= $dados->rg_cliente;
       $cpf=$dados->cpf_cliente;
       $email=$dados->email_cliente;  
  
   
   ?>
   <!--preenchendo o formulario com dados da consulta -->


   <h3> Alteração de cliente PDO </h3>
	
	<form action="altera_clientePDO.php" method="POST">
	
	  <label for="id"> Id </label>
      <input type="text" id="id" name="id" readonly value="<?php echo $id_cliente ?>">
        
	  
      <label for="nome"> Nome </label>
      <input type="text" id="nome" name="nome" value="<?php echo $nome ?>">

      <label for="rg"> RG </label>
      <input type="text" id="rg" name="rg" value="<?php echo $rg ?>">

      <label for="cpf"> CPF </label>
      <input type="text" id="cpf" name="cpf" value="<?php echo $cpf ?>">

      <label for="email"> Email </label>
      <input type="email" id="email" name="email" value="<?php echo $email ?>">
	      	 
    
      <input type="submit" value="Alterar">

   </form>

   <a href="index.php"> Inicio </a>
  
</body>
</html>
