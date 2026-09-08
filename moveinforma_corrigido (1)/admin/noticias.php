<?php
session_start();
if(empty($_SESSION['admin_id'])){
    header('Location: login.php');
    exit;
}
require __DIR__ . '/../config/db.php';
$erro = null;

//Cadastrar noticias (só roda quando o formulário é enviado)
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $titulo      = trim($_POST['titulo'] ?? '');
    $resumo      = trim($_POST['resumo'] ?? '');
    $imagem_url  = trim($_POST['imagem_url'] ?? '');

$destaque_home = isset($_POST['destaque_home'])? 1 : 0;
$favorito = isset($_POST['favorito'])? 1 : 0;
$disponivel_offline = isset($_POST['disponivel_offline'])? 1 : 0;

if ($titulo === "" || $resumo === ""){
    $erro = "Preencha pelo menos o título e o resumo";
}
else{
    $stmt = $pdo->prepare(
        'INSERT INTO noticias (titulo, resumo, imagem_url, destaque_home, favorito, disponivel_offline)
        VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$titulo, $resumo, $imagem_url, $destaque_home, $favorito, $disponivel_offline]);
    header('Location: noticias.php');
    exit;
}
}
//Listar (roda sempre, é o que aparece embaixo do formulário)

$stmt = $pdo->query('SELECT * FROM noticias ORDER BY id DESC');
$noticias = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Move Informa — Admin — Notícias</title>
  <link rel="icon" type="image/png" href="../img/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="../css/style.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-lg move-navbar sticky-top">
    <div class="container-page d-flex justify-content-between align-items-center">
      <span class="navbar-brand mb-0"><img src="../img/favicon.png" alt="" height="24" class="me-2">Move Informa — Admin</span>
      <div class="d-flex align-items-center gap-3">
        <a href="painel.php" class="link-muted text-decoration-none small">← Painel</a>
        <a href="logout.php" class="btn btn-move-ghost btn-sm">Sair</a>
      </div>
    </div>
  </nav>

  <main class="container-page py-4">
    <h1 class="section-title">Notícias</h1>
    <p class="section-subtitle">Cadastre novas notícias e gerencie as já existentes.</p>
    <?php if ($erro): ?>
         <div class="alert alert-danger py-2 small"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>     
      <!-- FORMULÁRIO DE CADASTRO -->
    <div class="move-card p-4 mb-5">
      <h5 class="mb-3">Nova notícia</h5>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Título</label>
          <input type="text" name="titulo" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Resumo</label>
          <textarea name="resumo" class="form-control" rows="2" required></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">URL da imagem</label>
          <input type="text" name="imagem_url" class="form-control" placeholder="https://...">
        </div>

        <div class="d-flex flex-wrap gap-4 mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="destaque_home" id="destaque_home">
            <label class="form-check-label" for="destaque_home">Aparecer no carrossel da home</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="favorito" id="favorito">
            <label class="form-check-label" for="favorito">Aparecer em Favoritos</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="disponivel_offline" id="disponivel_offline">
            <label class="form-check-label" for="disponivel_offline">Disponível offline</label>
          </div>
        </div>

        <button type="submit" class="btn btn-move-primary">Cadastrar notícia</button>
      </form>
    </div>

    <!-- LISTA DE NOTÍCIAS -->
    <h5 class="mb-3">Notícias cadastradas</h5>
    <?php if (empty($noticias)): ?>
        <p class="text-muted">Nenhuma notícia cadastrada ainda</p>
    <?php else: ?>    
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Título</th>
            <th>Home</th>
            <th>Favorito</th>
            <th>Offline</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
            <?php foreach ($noticias as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['titulo']) ?></td>
            <td><?= $item['destaque_home'] ? 'sim' : '-' ?></td>
            <td><?= $item['favorito'] ? 'sim' : '-' ?></td>
            <td><?= $item['disponivel_offline'] ? 'sim' : '-' ?></td>
            <td class="text-end">
              <a href="noticias_editar.php?id=<?= $item['id'] ?>" class="btn btn-move-outline btn-sm">Editar</a>
              <a href="noticias_excluir.php?id=<?= $item['id'] ?>" class="btn btn-move-ghost btn-sm" onclick="return confirm('Tem certeza que quer excluir esta notícia?');">Excluir</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
     <?php endif; ?>
  </main>  
</body>
</html>
