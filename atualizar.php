<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta http-equiv="X-UA-Compatible" content="ie=edge">
 <!-- Importa ícones do Font Awesome -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <title>Excluir - MYSQLI</title>
 
 <style>
/* Reset básico */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  -webkit-tap-highlight-color: transparent;
}

/* Estilo geral do body e layout */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #1f1f1f;
    color: #ccc;
    display: flex;
    align-items: center;
    min-height: 100vh;
    flex-direction: column; /* organiza o header e o form em coluna */
    position: relative; /* necessário para mensagens fixas funcionarem */
}

/* Mensagens fixas de sucesso ou erro */
.mensagem {
  position: fixed;
  top: 1rem;
  left: 50%;
  padding: 10px 20px;
  transform: translateX(-50%);
  z-index: 1000;
  border-radius: 20px;
}
.mensagem.sucesso { background: #4CAF50; color: #fff; }
.mensagem.erro { background: #f44336; color: #fff; }

/* Botão de voltar */
.voltar {
  position: absolute;
  top: 20px;
  left: 20px;
  text-decoration: none;
  font-size: 20px;
  color: #fff;
  background: #5e00b3;
  padding: 8px 12px;
  border-radius: 8px;
  transition: background 0.3s;
}
.voltar:hover {
  background: #a64ca6;
}

/* Container do formulário */
.container-form {
  width: 100%;
  display: flex;
  flex-direction: column;
  margin-top: 4rem;
  padding: 5px;
}

/* Formulário de atualização */
.form-atualizar {
  background: #141414;
  padding: 25px 20px;
  border-radius: 15px;
  box-shadow: 0 0 15px rgba(0, 128, 255, 0.3);
}

/* Título do formulário */
.form-excluir h2 {
  text-align: center;
  margin-bottom: 20px;
  font-size: 22px;
  color: #fff;
  letter-spacing: 1px;
}

/* Labels */
.organiza-dados {
  display: block;
  margin-bottom: 15px;
  font-weight: bold;
  color: #d1c0e0;
}

/* Inputs */
.dados {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  border: 2px solid #5e00b3;
  border-radius: 5px;
  background: #1a1a1a;
  color: #fff;
  transition: border-color 0.3s, box-shadow 0.3s;
}
.dados:focus {
  border-color: #a64ca6;
  box-shadow: 0 1px 4px #a64ca6;
  outline: none;
}

/* Botão */
button {
  width: 100%;
  padding: 12px;
  background:  #0080FF;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 10px;
  transition: background 0.3s, box-shadow 0.3s;
}
button:hover {
  background: #3399FF;   /* azul claro */
  box-shadow: 0 0 10px #66B2FF;
}
 </style>
</head>
<body>

<!-- Link para voltar para lista.php -->
<a href="lista.php" class="voltar">
 <i class=""><</i></a>

<?php
// Exibe mensagens de sucesso ou erro passadas via URL
if (isset($_GET['status']) && isset($_GET['msg'])) {
    $classe = $_GET['status'] === 'sucesso' ? 'sucesso' : 'erro';
    echo '<div class="mensagem '.$classe.'">'.htmlspecialchars($_GET['msg']).'</div>';
}
?>

<div class="container-form">
    <!-- Formulário para atualizar dados de um aluno -->
    <form action="atualizaraction.php" method="post" class="form-atualizar">
        <!-- Mostra o ID do aluno que será atualizado -->
        <h2>Atualizar - ID: <?php echo " ".$_GET['id']?></h2>
        
        <!-- Campo escondido para enviar o ID do aluno -->
        <input name="txtID" class="dados" type="hidden" value="<?php echo $_GET['id']?>">
        
        <!-- Campos de entrada de dados preenchidos com os valores atuais -->
        <label class="organiza-dados">Nome:
            <input name="nome" class="dados" value="<?php echo $_GET['nome']?>">
        </label>
        <label class="organiza-dados">1°bimestre:
            <input name="nota1" class="dados" value="<?php echo $_GET['nota1']?>">
        </label>
        <label class="organiza-dados">2°bimestre:
            <input name="nota2" class="dados" value="<?php echo $_GET['nota2']?>">
        </label>
        <label class="organiza-dados">3°bimestre:
            <input name="nota3" class="dados" value="<?php echo $_GET['nota3']?>">
        </label>  
        <label class="organiza-dados">4°bimestre:
            <input name="nota4" class="dados" value="<?php echo $_GET['nota4']?>">
        </label>

        <!-- Botão para enviar atualização -->
        <button type="submit">Atualizar</button>
    </form>
</div>

</body>
</html>