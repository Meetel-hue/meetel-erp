<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? e($title) . ' — ' : '' ?><?= e($config['app_name']) ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
    <?php require __DIR__ . '/../partials/navbar.php'; ?>

    <div class="app-body">
        <?php require __DIR__ . '/../partials/sidebar.php'; ?>

        <main class="app-content">
            <div class="container-fluid py-3">
                <?php require __DIR__ . '/../partials/alerts.php'; ?>
                <?= $content ?>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        window.APP_BASE_URL = <?= json_encode($config['base_url']) ?>;
        window.MAP_TILE_URL = <?= json_encode($config['map_tile_url']) ?>;
        window.MAP_ATTRIBUTION = <?= json_encode($config['map_attribution']) ?>;
    </script>
    <script src="<?= asset('assets/js/app.js') ?>"></script>
    <?php if (!empty($pageScripts)): foreach ($pageScripts as $script): ?>
        <script src="<?= asset($script) ?>"></script>
    <?php endforeach; endif; ?>
    <?php if (!empty($inlineScript)): ?>
        <script><?= $inlineScript ?></script>
    <?php endif; ?>
</body>
</html>
