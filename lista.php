<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <!-- Responsividade -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Compatibilidade com IE -->
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Ícones (font-awesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-
    awesome/4.7.0/css/font-awesome.min.css">

    <title>Listagem de Amigos - MYSQLI</title>

    <style type="text/css" media="all">
/* Variáveis de cores */
:root {
  --fundo-dark: #1f1f1f;
  --container-bg: rgba(20, 20, 20, 0.8);
  --roxo: rgba(106, 13, 173, 0.3);
--roxo-hover: #8b4dd1;  /* roxo mais suave e moderno */  --texto: #ccc;
  --texto-claro: #fff;
  --mensagem-sucesso: #4CAF50;
  --mensagem-erro: #f44336;
}

/* Reset básico (remove estilos padrão do navegador) */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', sans-serif;
}

/* Body principal */
body {
  background: var(--fundo-dark);
  color: var(--texto);
  display: flex;
  flex-direction: column;
  align-items: center;
  min-height: 100vh;
  padding: 0;
  position: relative;
}

/* Título */
h2 {
    width: 100%;
  text-align: center;
  font-family: Georgia, serif;
  font-weight: 400;
  margin-top: 1rem;
  margin-bottom: 0;
  letter-spacing: 0.05em;
}

/* Container que segura a tabela */
.container-tabela {
  width: 100%;
  max-width: 1000px;
  height: 70vh; 
  overflow-y: auto; /* scroll vertical */
  overflow-x: auto;
  background: var(--container-bg);
  border-radius: 16px;
  padding: 20px;
  box-shadow: 0 0 15px var(--roxo);
  backdrop-filter: blur(10px);
  margin-bottom: 0;
}

/* Tabela */
.tabela {
  width: 100%;
  min-width: 500px;
  border-collapse: collapse;
}

/* Cabeçalho da tabela */
.tabela thead {
    height: 40px;
    text-align: center;
  background: rgba(106, 13, 173, 0.2);
}

/* Células do cabeçalho */
.tabela th {
  padding: 12px;
      border-right: 1px solid rgba(255,255,255,0.1);
margin: 0;
  text-align: center;
  font-weight: 600;
  letter-spacing: 0.5px;
}

/* Células da tabela */
.tabela td {
  padding: 12px;
border-right: 1px solid rgba(255,255,255,0.1);
  gap: 10px;
    text-decoration: none;
   font-size: 17px;
border-bottom: 1px solid rgba(255,255,255,0.1);
  text-align: center;
}

/* Efeito hover nas linhas */
.tabela tbody tr:hover {
  background: rgba(106, 13, 173, 0.15);
  transition: background 0.2s;
}

/* Links de ação (editar/excluir) */
.tabela a {
  text-decoration: none;
  color: var(--texto-claro);
  background: var(--roxo);
  padding: 6px 10px;
  border-radius: 6px;
  transition: background 0.2s, transform 0.2s;
}

/* Hover dos links */
.tabela a:hover {
  background: var(--roxo-hover);
  transform: scale(1.02);
}

/* Botão voltar */
.voltar-Pinicio {
  position: absolute;
  top: 20px;
  left: 20px;
  text-decoration: none;
}

/* Ícone de seta */
.seta {
  display: inline-block;
  width: 15px;
  height: 15px;
  border-left: 3px solid var(--texto-claro);
  border-bottom: 3px solid var(--texto-claro);
  transform: rotate(45deg);
  transition: transform 0.2s, border-color 0.2s;
}

/* Hover da seta */
.voltar-Pinicio:hover .seta {
  transform: rotate(45deg) scale(1.2);
  border-color: var(--roxo-hover);
}

/* Mensagens (sucesso/erro) */
.mensagem {
  position: relative;
  top: 1rem;
  left: 50%;
  transform: translateX(-50%);
  padding: 10px 20px;
  border-radius: 20px;
  z-index: 1000;
}

/* Mensagem de sucesso */
.mensagem.sucesso {
  background: var(--mensagem-sucesso);
  color: var(--texto-claro);
}

/* Mensagem de erro */
.mensagem.erro {
  background: var(--mensagem-erro);
  color: var(--texto-claro);
}

/* Campo de busca */
.busca-dados {
  flex: 1;
  padding: 10px;
  border-radius: 10px;
  border: none;
  outline: none;
  background: #2a2a2a;
  color: white;
}

/* Botão da busca */
.botao-busca {
  padding: 10px 15px;
  border: none;
  border-radius: 10px;
  background: var(--roxo-hover);
  color: white;
  cursor: pointer;
  transition: 0.2s;
}

/* Hover do botão */
.botao-busca:hover {
  transform: scale(1.05);
}

/* Responsividade */
@media (max-width: 600px) {

  .container-tabela {
    padding: 10px;
  }

  .tabela th,
  .tabela td {
    padding: 8px;
    font-size: 1rem;
  }
}
    </style>
</head>

<body>

    <!-- Botão voltar -->
    <a href="index.php" class="voltar-Pinicio">
        <i class="seta"></i>
    </a>

            <?php
// Exibe mensagem vinda da URL (GET)
if (isset($_GET['status']) && isset($_GET['msg'])) {
    $classe = $_GET['status'] === 'sucesso' ? 'sucesso' : 'erro';
    echo '<div class="mensagem '.$classe.'">'.htmlspecialchars($_GET['msg']).'</div>';
}
?>

<br>
<br>

        <!-- Título da página -->
        <h2>Alunos cadastrados</h2>

    <!-- Formulário de busca -->
    <form method="GET" style="width:100%; max-width:1000px; display:flex; gap:10px; margin-bottom:10px;">

<input id="busca" class="busca-dados" type="text" name="busca" placeholder="Buscar por nome..."
 value="<?php echo isset($_GET['busca']) ? $_GET['busca'] : ''; ?>">
  
  <!-- Botão de buscar -->
  <button type="submit" class="botao-busca">
    🔍
  </button>

  <!-- Botão limpar -->
  <button type="button" onclick="limparBusca()" class="botao-busca">
  ❌
</button>
</form>

    <?php

// Dados de conexão com o banco
$servername = "sql301.infinityfree.com";
 $username = "if0_41485976";
 $password = "btSKbi3PLw";
 $dbname = "if0_41485976_lista";

// Cria conexão
    $conexao=new mysqli($servername, $username, $password, $dbname);

// Verifica erro
    if ($conexao->connect_error) {
    die("Connection failed: " . $conexao->connect_error);
    }
    

// Início da tabela
    echo '
    <div class="container-tabela">

    <table class="tabela" border="0">
    <thead>
    <tr>

    <th>codigo</th>
    <th>Nome</th>
    <th>1°bimestre</th>
    <th>2°bimestre</th>
    <th>3°bimestre</th>
    <th>4°bimestre</th>
        <th>Media</th>

    <th>Atualizar</th>
        <th>Excluir</th>

    </tr>

    </thead>

    ';

// Query padrão
    $sql="SELECT * FROM alunoconcluinte";
    
// Captura busca
$busca = isset($_GET['busca']) ? $conexao->real_escape_string($_GET['busca']) : '';

// Se tiver busca, filtra
if ($busca != '') {
    $sql = "SELECT *, (nota1 + nota2 + nota3 + nota4)/4 AS media 
            FROM alunoconcluinte 
            WHERE nome LIKE '%$busca%' 
            ORDER BY media DESC";
} else {
    // Se não, mostra tudo
    $sql = "SELECT *, (nota1 + nota2 + nota3 + nota4)/4 AS media 
            FROM alunoconcluinte 
            ORDER BY media DESC";
}    

// Executa query
    $resultado=$conexao -> query($sql);

// Verifica erro
    if (!$resultado) {
    die("Erro na query: " . $conexao->error);
}

// Loop nos resultados
    if ($resultado !=null) foreach($resultado as  $linha){
    
    echo '<tr>';
    echo '<td>'.$linha['id_alunoconcluinte'].'</td>';
    echo '<td>'.$linha['nome'].'</td>';
    echo '<td>'.$linha['nota1'].'</td>';
    echo '<td>'.$linha['nota2'].'</td>';
        echo '<td>'.$linha['nota3'].'</td>';
    echo '<td>'.$linha['nota4'].'</td>';

  // Define cor da média
  $cor = ($linha['media'] >= 6) ? "green" : "red";
     
// Exibe média formatada
echo '<td style="color: '.$cor.'">'.number_format($linha['media'], 1).'</td>';

// Botão atualizar
    echo '<td>
 <a href="atualizar.php?id='.$linha['id_alunoconcluinte'].'&nome='.$linha['nome'].'&nota1='.$linha['nota1'].'&nota2='.$linha['nota2'].'&nota3='.$linha['nota3'].'&nota4='.$linha['nota4'].'"><i>♾️</i></a></td>';

// Botão excluir
    echo '
<td>
 <a href="excluir.php?id='.$linha['id_alunoconcluinte'].'&nome='.$linha['nome'].'&nota1='.$linha['nota1'].'&nota2='.$linha['nota2'].'&nota3='.$linha['nota3'].'&nota4='.$linha['nota4'].'"><i>❌️</i></a></td>';

    echo '</tr>'; 

    }
    
// Fecha tabela
    echo '
    </table>
    </div>
    ';

// Fecha conexão
    $conexao->close();
    ?>
    

</body>

<script>

// Seleciona a mensagem
  const msg = document.querySelector('.mensagem');

// Se existir mensagem
  if(msg) {
    // Depois de 3 segundos, remove a mensagem
    setTimeout(() => {
      msg.style.transition = "opacity 0.5s";
      msg.style.opacity = 0;

      // Depois do fade, remove do DOM
      setTimeout(() => msg.remove(), 500);

    }, 3000); // 3 segundos
  }

// Busca em tempo real (JS)
  const input = document.getElementById('busca');

  input.addEventListener("keyup", function (){
      let valor = input.value.toLowerCase();
      let linhas = document.querySelectorAll('tbody tr');

      linhas.forEach(linha => {
          
let nome = linha.children[1].textContent.toLowerCase();

// Mostra ou esconde linha
    linha.style.display = nome.includes(valor) ? "" : "none";   
          }
);
  } );

// Limpa busca e recarrega
  function limparBusca() {
  const input = document.getElementById('busca');
  input.value = "";

  // envia o formulário sem nada (ativa o PHP)
  input.form.submit();
}

</script>

</html>