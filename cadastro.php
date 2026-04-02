<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta http-equiv="X-UA-Compatible" content="ie=edge">
 <!-- Importa ícones do Font Awesome -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
 <title>Cadastro form- MYSQLI</title>
 
 <style>
 /* Reset básico e box-sizing */
* {
     margin: 0;
     padding: 0;
     box-sizing: border-box;
     -webkit-tap-highlight-color: transparent; /* Remove destaque ao tocar no mobile */
}

/* Estilo do body e layout geral */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #1f1f1f;
    color: #ccc;
 display: flex;
    flex-direction: column;
    align-items: center;
    min-height: 100vh;
    
    position: relative; /* necessário para mensagens fixas funcionarem */
}

header {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

/* Estilo geral do formulário */
form {
    width: 90%;
    margin: 4rem auto;
    padding: 20px;
    background: #1a1a1a;
    border-radius: 20px;
    box-shadow: 0 0 10px rgba(128, 0, 128, 0.2);
    font-family: Arial, sans-serif;
    color: #fff;
}


form h2{
    font-weight: 500;
    text-align: center;
    letter-spacing: 1.5px;
    font-size: 25px;
}

/* Estilo dos inputs e textarea */
input[type="text"],
input[type="number"],
input[type="password"],
textarea {
  width: 100%;
  padding: 10px;
  margin: 10px 0 20px 0;
  border: 2px solid #5e00b3;
  border-radius: 5px;
  background: #141414;
  color: #fff;
  transition: border-color 0.3s, box-shadow 0.3s;
}

/* Destaque roxo ao focar */
input[type="text"]:focus,
input[type="number"]:focus,
input[type="password"]:focus,
textarea:focus {
  border-color: #a64ca6;
  box-shadow: 0 1px 4px #a64ca6;
  outline: none;
}

/* Estilo do botão */
button {
  width: 100%;
  padding: 12px;
  background: #5e00b3;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s, box-shadow 0.3s;
}

/* Efeito hover do botão */
button:hover {
  background: #a64ca6;
  box-shadow: 0 0 10px #a64ca6;
}

/* Botão de voltar para página inicial */
.voltar-Pinicio {
  position: absolute;
  top: 20px;
  left: 20px;
  text-decoration: none;
  font-size: 20px;
  color: #fff;
  background: #5e00b3;
  padding: 8px 12px;
  border-radius: 8px;
  transition: 0.3s;
}

.voltar-Pinicio:hover {
  background: #a64ca6;
}

/* Estilo das labels */
label {
  font-weight: bold;
  margin-bottom: 5px;
  display: block;
  color: #d1c0e0;
}

/* Mensagens de erro ou sucesso */
span.error {
  color: #ff4d6d;
  font-size: 0.9em;
}

.container-form {
    width: 100%;
    padding: 5px;
}

/* Mensagem fixa na tela */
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

</style>
</head>
<body>

<header>
    <!-- Link para voltar à página inicial -->
    <a href="index.php" class="voltar-Pinicio">
        <i class="seta"><</i>
    </a>   
</header>

<?php
// Verifica se existe status e mensagem na URL para exibir alert
if (isset($_GET['status']) && isset($_GET['msg'])) {
    $classe = $_GET['status'] === 'sucesso' ? 'sucesso' : 'erro';
    echo '<div class="mensagem '.$classe.'">'.htmlspecialchars($_GET['msg']).'</div>';
}
?>

<div class="container-form">
    <!-- Formulário para cadastro de aluno -->
    <form action="cadastroAction.php" method="post" accept-charset="utf-8">
        <h2>Cadastre um aluno</h2><br>
        
        <label for="nome"> Nome: 
            <input type="text" name="nome">
        </label>
        <label for="nota1">1°bimestre:
            <input type="number" max="10" name="nota1" value="" >
        </label>
        <label for="nota2">2°bimestre:
            <input type="number" max="10" name="nota2" value="" >
        </label>       
        <label for="nota3">3°bimestre:
            <input type="number" max="10" name="nota3" value="" >
        </label>   
        <label for="nota4">4°bimestre:
            <input type="number" max="10" name="nota4" value="" >
        </label>
        
        <button type="submit" name="botao-adicionar">    
            <i>Adicionar</i>
        </button>

    </form>
</div>

</body>

<script>
// Seleciona a mensagem de alerta
const msg = document.querySelector('.mensagem');
if(msg) {
    // Depois de 3 segundos, inicia fade out da mensagem
    setTimeout(() => {
      msg.style.transition = "opacity 0.5s";
      msg.style.opacity = 0;
      // Após o fade, remove do DOM
      setTimeout(() => msg.remove(), 500);
    }, 3000); // 3000ms = 3 segundos
}
</script>

</html>