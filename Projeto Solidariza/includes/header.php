<?php 

    if(session_status() == PHP_SESSION_NONE){
        session_start();
    }
    $estalogado = isset($_SESSION['usuario']);

    $primeiroNome = '';
    if($estalogado){
        $primeiroNome = explode(' ', $_SESSION['usuario_nome']);
        $primeiroNome = $primeiroNome[0];
    }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solidariza Conecta Doadores e Causas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <div class="cabecalho-principal">

            <nav class="navbar">

                <div class="logo">
                    <a href="index.php">
                        <img src="./assets/img/logo.png" alt="Logo Solidariza">
                        <h1>Solidariza</h1>
                    </a>
                </div>
                <button class="menu-toggle" aria-label="Abrir menu">
                    <span class="linha"></span>
                    <span class="linha"></span>
                    <span class="linha"></span>
                </button>
                <div class="menu-links">
                    <a href="index.php">Início</a>
                    <a href="#campanhas">Campanhas</a>
                    <?php if($estalogado): ?>

                    <li>
                        <a href="painel.php" class="link-entrar">
                            Olá, <?php echo htmlspecialschars($primeiroNome); ?>
                        </a>
                    </li>
                    <li><a href="actions/auth_logout.php">Sair</a></li>
                    <?php else: ?>
                    <a href="login.php">Entrar</a>
                    <a href="cadastrar.php">Cadastrar</a>
                    <?php endif; ?>
                </div>

            </nav>

        </div>
    </header>

