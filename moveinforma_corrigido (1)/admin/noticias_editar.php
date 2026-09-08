<?php
session_start();

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require __DIR__ . '/../config/db.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id === 0) {
    header('Location: noticias.php');
    exit;
}

$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo     = trim($_POST['titulo'] ?? '');
    $resumo     = trim($_POST['resumo'] ?? '');
    $imagem_url = trim($_POST['imagem_url'] ?? '');

    $destaque_home      = isset($_POST['destaque_home']) ? 1 : 0;
    $favorito           = isset($_POST['favorito']) ? 1 : 0;
    $disponivel_offline = isset($_POST['disponivel_offline']) ? 1 : 0;

    if ($titulo === '' || $resumo === '') {
        $erro = 'Preencha pelo menos o título e o resumo.';
    } else {
        $stmt = $pdo->prepare(
            'UPDATE noticias
             SET titulo = ?, resumo = ?, imagem_url = ?, destaque_home = ?, favorito = ?, disponivel_offline = ?
             WHERE id = ?'
        );
        $stmt->execute([$titulo, $resumo, $imagem_url, $destaque_home, $favorito, $disponivel_offline, $id]);

        header('Location: noticias.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM noticias WHERE id = ?');
    $stmt->execute([$id]);
    $noticia = $stmt->fetch();

    if (!$noticia) {
        header('Location: noticias.php');
        exit;
    }
} else {
    $noticia = [
        'id' => $id,
        'titulo' => $titulo,
        'resumo' => $resumo,
        'imagem_url' => $imagem_url,
        'destaque_home' => $destaque_home,
        'favorito' => $favorito,
        'disponivel_offline' => $disponivel_offline,
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Move Informa — Admin — Editar notícia</title>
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
        <a href="noticias.php" class="link-muted text-decoration-none small">← Notícias</a>
        <a href="logout.php" class="btn btn-move-ghost btn-sm">Sair</a>
      </div>
    </div>
  </nav>

  <main class="container-page py-4" style="max-width:640px;">
    <h1 class="section-title">Editar notícia</h1>

    <?php if ($erro): ?>
      <div class="alert alert-danger py-2 small"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <div class="move-card p-4">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Título</label>
          <input type="text" name="titulo" class="form-control" required
                 value="<?= htmlspecialchars($noticia['titulo']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Resumo</label>
          <textarea name="resumo" class="form-control" rows="2" required><?= htmlspecialchars($noticia['resumo']) ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">URL da imagem</label>
          <input type="text" name="imagem_url" class="form-control"
                 value="<?= htmlspecialchars($noticia['imagem_url']) ?>">
        </div>

        <div class="d-flex flex-wrap gap-4 mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="destaque_home" id="destaque_home"
                   <?= $noticia['destaque_home'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="destaque_home">Aparecer no carrossel da home</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="favorito" id="favorito"
                   <?= $noticia['favorito'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="favorito">Aparecer em Favoritos</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="disponivel_offline" id="disponivel_offline"
                   <?= $noticia['disponivel_offline'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="disponivel_offline">Disponível offline</label>
          </div>
        </div>

        <button type="submit" class="btn btn-move-primary">Salvar alterações</button>
        <a href="noticias.php" class="btn btn-move-ghost">Cancelar</a>
      </form>
    </div>
  </main>

</body>
</html>
