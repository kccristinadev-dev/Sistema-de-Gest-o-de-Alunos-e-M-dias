<?php
// Configuração do servidor e credenciais do banco de dados
$servername = "sql301.infinityfree.com";
$username = "if0_41485976";
$password = "btSKbi3PLw";
$dbname = "if0_41485976_lista";

// Criando conexão com o banco de dados
$conexao = new mysqli($servername, $username, $password, $dbname);

// Verificando se a conexão falhou
if ($conexao->connect_error) {
    // Redireciona para cadastro.php com mensagem de erro
    header("Location: cadastro.php?status=erro&msg=".urlencode("Falha na conexão"));
    exit();
}
if (
   !empty($_POST['nome']) &&
    !empty($_POST['nota1']) &&
    !empty($_POST['nota2']) &&
    !empty($_POST['nota3']) &&
    !empty($_POST['nota4'])
)
{
    
// Preparando o comando SQL para inserir dados na tabela alunoconcluinte
$stmt = $conexao->prepare("INSERT INTO alunoconcluinte (nome, nota1, nota2, nota3, nota4) VALUES (?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sdddd",
    $_POST['nome'],
    $_POST['nota1'],
    $_POST['nota2'],
    $_POST['nota3'],
    $_POST['nota4']
);

if ($stmt->execute()) {
    header("Location: cadastro.php?status=sucesso&msg=" . urlencode("Aluno adicionado com sucesso"));
} else {
    header("Location: cadastro.php?status=erro&msg=" . urlencode("Erro ao cadastrar"));
}
}

else {
    header("Location: cadastro.php?status=erro&msg=" . urlencode("Preencha todos os campos"));
    exit();
}
// Fechando a conexão com o banco
$conexao->close();
exit();
?>