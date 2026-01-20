<?php
 //1- realizando a conexao com o banco de dados(local,usuario,senha,nomeBanco)
 
  include "conexaoPDO.php";

  /*2- pegando os dados vindos do formulario e armazenando em variaveis */
  $n=filter_input(INPUT_POST,'nome',FILTER_SANITIZE_STRING);
  $r=filter_input(INPUT_POST,'rg',FILTER_SANITIZE_STRING);
  $c=filter_input(INPUT_POST,'cpf',FILTER_SANITIZE_STRING);
  $e=filter_input(INPUT_POST,'email',FILTER_SANITIZE_STRING);
  
  /*A funcao filter_input substitui o $_POST, uma vez que filtra a entrada de dados recebida
  Sintaxe: filter_input(input_type, variable, filter, options)
  input_type- tipo de input (neste caso INPUT_POST)
  variable - nome do objeto que está passando o valor para ser recebid
  filter_sanitize_string - filtra caracteres indesejados*/

  
  /*3- criando o comando sql para insercao do registro */
  $stmt = $con->prepare("INSERT INTO tb_cliente(nome_cliente, rg_cliente, cpf_cliente,email_cliente) VALUES(?, ?,? ,?)");
  $stmt->bindParam(1,$n);
  $stmt->bindParam(2,$r);
  $stmt->bindParam(3,$c);
  $stmt->bindParam(4,$e);
  /*o metodo prepare é encarregado de preparar uma operação no banco de dados, neste caso está preparando o insert */

  /*4- executando o comando sql */
  $stmt->execute();
  /*o metodo execute é responsável por executar o comando preparado acima */

  /*5- verificando se o comando sql foi executado */
   if( $stmt->rowCount() > 0 ) {
   echo "Inserido  com sucesso pdo";
} else {
   echo "Erro na inclusao pdo" ;
}

  echo "<br> <a href='lista_cliente.php'>Listar Cliente </a>"; 
  echo "<br> <a href='lista_clientePDO.php'>Listar Cliente PDO </a>"; 
  echo "<br>";
  echo "<a href='index.php'> Inicio </a>";

?>