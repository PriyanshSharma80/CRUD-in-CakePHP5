<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->fetch('title') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">CakePHP CRUD</a>
            <div class="navbar-nav ms-auto">
                <?php if ($this->request->getAttribute('identity')): ?>
                    <span class="navbar-text me-3">
                        Welcome, <?= h($this->request->getAttribute('identity')->getOriginalData()->name) ?>
                    </span>
                    <?php if ($this->request->getAttribute('identity')->getOriginalData()->role === 'Admin'): ?>
                        <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'dashboard']) ?>">Admin Dashboard</a>
                    <?php else: ?>
                        <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']) ?>">Dashboard</a>
                        <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>">Profile</a>
                    <?php endif; ?>
                    <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>">Logout</a>
                <?php else: ?>
                    <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>">Login</a>
                    <a class="nav-link" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>