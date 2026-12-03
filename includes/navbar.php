<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= $base ?>index.php">
            <i class="bi bi-car-front-fill"></i> Bruce Wheels
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <!-- role based dapat tong links, so depending on the role, magbabago dapat yung lalabas here (example: admin so dapay may reports and such) -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>catalog.php">Catalog</a></li>

                <li class="nav-item"><a class="nav-link" href="<?= $base ?>customer/reservations.php">My
                        Reservations</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>customer/wishlist.php">Wishlist</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a href="<?= $base ?>login.php" class="btn btn-outline-light btn-sm">Log in</a>
                <a href="<?= $base ?>register.php" class="btn btn-bat btn-sm">Register</a>
            </div>
        </div>
    </div>
</nav>