<!DOCTYPE html>
<html lang="pt-br">
<head>
 <!-- Charset -->
 <meta charset="UTF-8">

 <!-- Responsividade -->
 <meta name="viewport" content="width=device-width, initial-scale=1.0">

 <!-- Compatibilidade -->
 <meta http-equiv="X-UA-Compatible" content="ie=edge">

 <!-- Ícones -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-
awesome/4.7.0/css/font-awesome.min.css">

 <title>Excluir - MYSQLI</title>
 
  <style>

/* Reset básico */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  -webkit-tap-highlight-color: transparent;
}

/* Body principal */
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
/* Botão de voltar */
    gap: 1rem;
}

/* Mensagem de feedback */
.mensagem {
  position: fixed;
  top: 1rem;
  left: 50%;
  padding: 10px 20px;
  transform: translateX(-50%);
  z-index: 1000;
  border-radius: 20px;
}

/* Mensagem sucesso */
.mensagem.sucesso { background: #4CAF50; color: #fff; }

/* Mensagem erro */
.mensagem.erro { background: #f44336; color: #fff; }

/* Botão voltar */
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

/* Hover botão voltar */
.voltar:hover {
  background: #a64ca6;
}

/* Container do formulário */
.container-form {
  width: 100%;
  padding: 5px;
  margin-top: 4rem;
}

/* Formulário */
.form-excluir {
  background: #141414;
  padding: 25px 20px;
  border-radius: 15px;
  box-shadow: 0 0 15px rgba(128,0,128,0.3);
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

/* Foco nos inputs */
.dados:focus {
  border-color: #a64ca6;
  box-shadow: 0 1px 4px #a64ca6;
  outline: none;
}

/* Botão excluir */
button {
  width: 100%;
  padding: 12px;
  background: #B22222; /* vermelho escuro */
  color: #fff;
  border: none;
  border-radius: 5px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 10px;
  transition: background 0.3s, box-shadow 0.3s;
}

/* Hover botão */
button:hover {
  background: #FF4040; /* vermelho claro */
  box-shadow: 0 0 10px #FF7F7F; /* brilho vermelho */
}

 </style>
</head>

<body>

<!-- Botão voltar -->
<a href="lista.php" class="voltar">
 <i class=""><</i></a>

 <?php
// Exibe mensagem de sucesso ou erro via GET
if (isset($_GET['status']) && isset($_GET['msg'])) {
    $classe = $_GET['status'] === 'sucesso' ? 'sucesso' : 'erro';
    echo '<div class="mensagem '.$classe.'">'.htmlspecialchars($_GET['msg']).'</div>';
}
?>

<!-- Container do formulário -->
<div class="container-form">
    
    <!-- Formulário de exclusão -->
    <form action="excluiraction.php" method="post" class="form-excluir">

        <!-- Título com ID -->
        <h2>EXLUIR - ID: <?php echo " ".$_GET['id']?></h2>

  <!-- Campo oculto com ID -->
  <input name="txtID" class="dados" type="hidden" value="<?php echo $_GET['id']?>">
  
  <!-- Nome (apenas visualização) -->
  <label class="organiza-dados">Nome:
 <input name="nome" class="dados" disabled value="<?php echo $_GET['nome']?>">
  </label>
 
  <!-- Nota 1 -->
  <label class="organiza-dados">1°bimestre:
 <input name="apelido" class="dados" disabled value="<?php echo $_GET['nota1']?>">
   </label>

    <!-- Nota 2 -->
    <label class="organiza-dados">2°bimestre:
 <input name="nota2" class="dados" disabled value="<?php echo $_GET['nota2']?>">
     </label>

     <!-- Nota 3 -->
     <label class="organiza-dados">3°bimestre:
 <input name="nota3" class="dados" disabled value="<?php echo $_GET['nota3']?>">
</label>  

<!-- Nota 4 -->
<label class="organiza-dados">4°bimestre:
 <input name="nota4" class="dados" disabled value="<?php echo $_GET['nota4']?>">
     </label>

<!-- Botão de excluir -->
<button type="submit">Excluir</button>

    </form>
    
</div>
 
 </body>
 </html>