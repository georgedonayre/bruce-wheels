<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= e(url('index.php')) ?>">
            <i class="bi bi-car-front-fill"></i> Bruce Wheels
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= e(url('catalog.php')) ?>">Catalog</a>
                </li>

                <?php
                // TODO: customer and role-based nav links using $_SESSION['role'] ('customer', 'staff', 'admin')
                ?>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <span class="nav-link text-dim">
                            Hi, <?= e($_SESSION['full_name']) ?>
                            <?php if (($_SESSION['role'] ?? 'customer') !== 'customer'): ?>
                                <span class="badge bg-warning text-dark ms-1"><?= e(ucfirst($_SESSION['role'])) ?></span>
                            <?php endif; ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-warning btn-sm" href="<?= e(url('logout.php')) ?>">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(url('login.php')) ?>">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-bat btn-sm" href="<?= e(url('register.php')) ?>">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>