<?php

// Dados de conexão com o banco
$servername = "sql301.infinityfree.com";
 $username = "if0_41485976";
 $password = "btSKbi3PLw";
 $dbname = "if0_41485976_lista";

// Cria conexão com MySQL
 $conexao = new mysqli($servername, $username, $password, $dbname);

// Verifica erro de conexão
 if ($conexao->connect_error) {

// Redireciona em caso de erro
header("Location: cadastro.php?status=erro&msg=".urlencode("Falha na conexão"));
    exit();
    }

// Pega o ID enviado pelo formulário (garante que seja número)
    $id = intval($_POST['txtID']); 

// Query para deletar o aluno
    $sql = "DELETE FROM alunoconcluinte WHERE id_alunoconcluinte = $id";

// Executa a query
if ($conexao->query($sql) === TRUE) {

// Se deu certo, redireciona com sucesso
header("Location: excluir.php?status=sucesso&msg=".urlencode("Aluno excluido com sucesso"));}

// Se deu erro
else {

// Redireciona com erro
  header("Location: excluir.php?status=erro&msg=".urlencode("Erro"));
}

// Fecha conexão
 $conexao->close();

// Encerra script
 exit();

 ?>