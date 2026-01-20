<?php
  /*1- realizando a conexao com o banco de dados(local,usuario,
   senha,nomeBanco)*/
 
   include "conexaoPDO.php";


  /*2- pegando os dados vindos do formulario e armazenando em variaveis */
  $id=filter_input(INPUT_POST,'id',FILTER_SANITIZE_STRING);
  $n=filter_input(INPUT_POST,'nome',FILTER_SANITIZE_STRING);
  $r=filter_input(INPUT_POST,'rg',FILTER_SANITIZE_STRING);
  $c=filter_input(INPUT_POST,'cpf',FILTER_SANITIZE_STRING);
  $e=filter_input(INPUT_POST,'email',FILTER_SANITIZE_STRING);

  /*3- criando o comando sql para alteracao do registro */
   $stmt = $con->prepare("UPDATE tb_cliente SET nome_cliente = ?, rg_cliente  = ? ,
    cpf_cliente= ? , email_cliente = ? WHERE id_cliente = ?");
  $stmt->bindParam(1,$n );
  $stmt->bindParam(2,$r);
  $stmt->bindParam(3,$c);
  $stmt->bindParam(4,$e);
  $stmt->bindParam(5,$id);

  /*4- executando o comando sql */
  $stmt->execute();
  
 /*5- verificando se o comando sql foi executado */
  if( $stmt->rowCount() > 0 ) {
   echo "Alterado  com sucesso pdo";
} else {
   echo "Erro na alteracao" ;
}


   echo "<br> <a href='lista_cliente.php'>Listar Cliente </a>";
   echo "<br> <a href='lista_clientePDO.php'>Listar Cliente PDO</a>";

?>