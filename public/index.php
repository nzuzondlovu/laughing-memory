<?php

require_once __DIR__ . '/../db.php';
session_start();

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;

unset($_SESSION['old'], $_SESSION['errors'], $_SESSION['success']);

$token = csrf_token();
$config = require __DIR__ . '/../config.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Contact Form</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/app.css" rel="stylesheet">
</head>

<body>
    <main class="container">
        <div class="py-4 text-center">
            <h2>Get in touch</h2>
            <p class="lead">Fill the form below and we'll show you magic.</p>
        </div>

        <div class="card form-card shadow-sm mb-4">
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success" role="alert">
                        <?= e($success) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        Please fix the errors below.
                    </div>
                <?php endif; ?>

                <form id="contactForm" action="submit.php" method="post" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input required type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" maxlength="255">
                        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input required type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" maxlength="255">
                        <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">South African phone</label>
                        <input required type="tel" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" maxlength="50" placeholder="e.g. 082 345 6789 or +27 82 345 6789">
                        <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea required class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>" id="message" name="message" maxlength="5000"><?= e($old['message'] ?? '') ?></textarea>
                        <?php if (isset($errors['message'])): ?><div class="invalid-feedback"><?= e($errors['message']) ?></div><?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button class="btn btn-primary" type="submit">Send message</button>
                            <a class="btn btn-outline-secondary" href="list.php">View entries</a>
                        </div>
                        <small class="text-muted">All fields required</small>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/app.js"></script>
</body>

</html>