<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<!-- Responsividade -->
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Projeto - MYSQLI</title>

<style>
/* Reset básico */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  -webkit-tap-highlight-color: transparent;
}

/* Estilo geral do body */
body {
  font-family: Arial, sans-serif;
  background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
  color: #e5e5e5;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

/* Tema escuro */
body.dark {
  background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
  color: #e5e5e5;
}

/* Tema claro */
body.light {
  background: #f5f5f5;
  color: #222;
}

/* Botão no modo escuro */
body.dark #theme-toggle {
  background: #a64ca6;
  color: #fff;
}

/* Botão no modo claro */
body.light #theme-toggle {
  background: #555;
  color: #fff;
}

/* Ajuste do título no modo claro */
body.light h1 {
  color: #222; /* título legível */
}

/* Container central */
.container {
  width: 60%;
  text-align: center;
}

/* Título principal */
h1 {
  font-size: 28px;
  font-weight: 600;
  margin-bottom: 30px;
  color: #ffffff;
}

/* Botão de troca de tema */
#theme-toggle {
  position: absolute;
  top: 20px;
  right: 20px;
  padding: 10px 14px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s;
}

/* Container dos cards */
.boxes {
  display: flex;
  gap: 20px;
}

/* Estilo dos cards no modo claro */
body.light .box {
  background: transparent;
  border: 2px solid #000; /* define limite do card */
}

/* Ícone no modo claro */
body.light .box i{
     color: #222; /* título legível */
}

/* Card */
.box {
  flex: 1;
  background: #1f1f1f;
  border-radius: 16px;
  padding: 30px 20px;
  text-align: center;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

/* Linha decorativa do card */
.box::after {
  content: "";
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  height: 3px;
  background: linear-gradient(90deg, transparent, #a64ca6, transparent);
  opacity: 0.7;
}

/* Hover do card */
.box:hover {
  transform: translateY(-8px) scale(1.02);
  border: 2px solid  #a64ca6;
}

/* Links */
a {
  text-decoration: none;
  color: white;
}

/* Ícone */
.icon {
  font-size: 70px;
  margin-bottom: 10px;
}

/* Texto dentro do card */
.text {
  font-size: 18px;
  font-weight: 500;
  color: #ddd;
}

/* Responsividade */
@media (max-width: 700px) {
  .container {
    width: 90%;
  }

  .boxes {
    flex-direction: column;
  }
}

</style>

</head>

<body>

<!-- Classe inicial do tema -->
<body class="dark">

<!-- Botão que alterna tema -->
<button id="theme-toggle">☀️</button>

<!-- Container principal -->
<div class="container">

    <!-- Título -->
    <h1>Registro de alunos</h1>

    <!-- Área dos cards -->
    <div class="boxes">

            <!-- Link para cadastro -->
            <a href="cadastro.php" class="box">
           <i class="text">Adicionar</i>
            </a>

            <!-- Link para listagem -->
            <a href="lista.php" class="box">
                <i class="text">Listar</i>
            </a>

    </div>
</div>

</body>

<script>

// Seleciona botão
const toggle = document.getElementById('theme-toggle');

// Evento de clique
toggle.addEventListener('click', () => {

  // Se estiver no modo escuro
  if(document.body.classList.contains('dark')){

    // Troca para claro
    document.body.classList.remove('dark');
    document.body.classList.add('light');

    // Muda ícone
    toggle.textContent = "🌙";

  } else {

    // Troca para escuro
    document.body.classList.remove('light');
    document.body.classList.add('dark');

    // Muda ícone
    toggle.textContent = "☀️";
  }
});

</script>
</html>