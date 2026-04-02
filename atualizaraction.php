<?php
// Configuração do servidor e credenciais do banco de dados
$servername = "sql301.infinityfree.com";
$username = "if0_41485976";
$password = "btSKbi3PLw";
$dbname = "if0_41485976_lista";

// Cria a conexão com o banco de dados
$conexao = new mysqli($servername, $username, $password, $dbname);

// Verifica se houve erro na conexão
if ($conexao->connect_error) {
    // Redireciona para cadastro.php com mensagem de erro
    header("Location: cadastro.php?status=erro&msg=".urlencode("Falha na conexão"));
    exit();
}

// Monta a query SQL para atualizar os dados do aluno com base no ID enviado via POST
$sql = "UPDATE alunoconcluinte SET nome = '".$_POST['nome']."', nota1 = '".
$_POST['nota1']."',
 nota2 ='".$_POST['nota2']."',nota3 ='".$_POST['nota3']."', nota4 ='".$_POST['nota4']."' WHERE id_alunoconcluinte =". $_POST['txtID'].";";

// Executa a query e verifica se funcionou
if ($conexao->query($sql) === TRUE) {
    // Redireciona para lista.php com mensagem de sucesso
    header("Location: lista.php?status=sucesso&msg=".urlencode("Amigo atualizado com sucesso"));
} else {
    // Redireciona para lista.php com mensagem de erro
    header("Location: lista.php?status=erro&msg=".urlencode("Erro"));
}

// Fecha a conexão com o banco de dados
$conexao->close();
exit();
?>