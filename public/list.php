<?php

require_once __DIR__ . '/../db.php';
session_start();

$config = require __DIR__ . '/../config.php';
$perPage = $config['app']['per_page'] ?? 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $perPage;

$total = (int)$pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
$totalPages = (int)ceil($total / $perPage);

$stmt = $pdo->prepare('SELECT id, name, email, phone, message, created_at FROM contacts ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$links = pager($page, max(1, $totalPages), 'list.php');
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Entries</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/app.css" rel="stylesheet">
</head>

<body>
    <main class="container">
        <div class="py-4 text-center">
            <h2>Saved Entries</h2>
            <p class="lead">Recent submissions are listed below.</p>
        </div>

        <div class="card list-card shadow-sm mb-4">
            <div class="card-body">
                <?php if (empty($rows)): ?>
                    <div class="alert alert-info">No entries yet. <a href="index.php">Add one</a>.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $r): ?>
                                    <tr>
                                        <td class="text-nowrap"><?= e($r['created_at']) ?></td>
                                        <td><?= e($r['name']) ?></td>
                                        <td><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></td>
                                        <td><?= e($r['phone']) ?></td>
                                        <td style="max-width:420px; white-space:pre-wrap;"><?= e($r['message']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                <?php foreach ($links as $link): ?>
                                    <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                                        <a class="page-link" href="<?= e($link['url']) ?>"><?= e($link['page']) ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex justify-content-between mb-4">
            <a class="btn btn-outline-secondary" href="index.php">Back to form</a>
            <div class="text-muted small">Total entries: <?= e((string)$total) ?></div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>