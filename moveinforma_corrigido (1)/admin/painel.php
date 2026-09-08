<?php
session_start();
if(empty($_SESSION['admin_id'])){
    header('Location: login.php');
    exit;
}
$nomeAdmin = $_SESSION['admin_nome'];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Move Informa - Painel Admin</title>
    <link rel="icon" type="image/png" href="../img/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg move-navbar sticky-top">
        <div class="container-page d-flex justify-content-between align-items-center">
            <span class="navbar-brand mb-0">
                <img src="../img/favicon.png" alt="" height="28" class="me-2">Move Informa — Admin
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">Olá, <?= htmlspecialchars($nomeAdmin) ?></span>  
               <a href="logout.php" class="btn btn-move-ghost btn-sm">Sair</a>   
        </div>
        </div>
    </nav>
    <main class="container-page py-4">
        <h1 class="section-title">Painel administrativo</h1>
        <p class="section-subtitle">O que você quer gerenciar</p>

        <div class="row g-4">
            <div class="col-sm-6 col-lg-4">
                <a href="noticias.php" class="text-decoration-none text-reset">
                    <div class="move-card p-4">
                        <h5 class="card-title">Notícias</h5>
                        <p class="card-text text-muted small mb-0">Cadastrar e editar as noticias da home e dos favoritos.</p>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-4">
                <a href="glossario.php" class="text-decoration-none text-reset">
                    <div class="move-card p-4">
                        <h5 class="card-title">Glossário</h5>
                        <p class="card-text text-muted small mb-0">Cadastrar e editar os termos do glossário.</p>
                    </div>
                </a>
            </div>
        </div>
</main>
</body>
</html>
