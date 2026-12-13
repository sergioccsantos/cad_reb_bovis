<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#183d32">
    <title><?= h($title) ?> · Fazenda Velho Oeste</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/app.css" rel="stylesheet">
</head>
<body>
<header class="topbar no-print">
    <a class="brand" href="index.php"><span class="brand-mark">VO</span><span><strong>Velho Oeste</strong><small>CAS Saints · Saints Agro</small></span></a>
    <button class="nav-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">☰</button>
    <nav class="main-nav">
        <a href="index.php" class="<?= $page === 'dashboard' ? 'active' : '' ?>">Visão geral</a>
        <a href="index.php?page=animals" class="<?= in_array($page, ['animals','animal_form'], true) ? 'active' : '' ?>">Animais</a>
        <a href="index.php?page=lots" class="<?= in_array($page, ['lots','lot_form'], true) ? 'active' : '' ?>">Lotes</a>
        <a href="index.php?page=numbers" class="<?= $page === 'numbers' ? 'active' : '' ?>">Brincos</a>
        <a href="index.php?page=print" class="<?= $page === 'print' ? 'active' : '' ?>">Relatórios</a>
        <a href="index.php?page=settings" class="<?= $page === 'settings' ? 'active' : '' ?>">Listas</a>
    </nav>
</header>
<main class="container-fluid app-content">
    <?php if ($flashMessage): ?>
        <div class="alert alert-<?= $flashMessage['kind'] === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show no-print" role="alert">
            <?= h($flashMessage['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>
    <?php require __DIR__ . '/' . $page . '.php'; ?>
</main>
<footer class="app-footer no-print">Fazenda Velho Oeste <span>·</span> Gestão pecuária</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
