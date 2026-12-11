<?php /** @var array|null $currentUser */ ?>
<?php /** @var string $csrfToken */ ?>
<?php /** @var string|null $flash */ ?>
<?php /** @var string|false $content */ ?>
<?php /** @var int $cartCount */ ?>
<?php /** @var string $activePage */ ?>
<?php $activeNavClasses = 'active border-bottom border-3 border-white'; ?>

<!DOCTYPE html>
<html lang="cs">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'FreshCart') ?> | FreshCart</title>
    <link rel="icon" type="image/jpeg" href="assets/freshcartLogo2.jpeg">
    <link href="assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --fc-green: #436436;
            --fc-background: #F1E0C5;
            --fc-surface: #C9B79C;
            --fc-accent: #BC2C1A;
            --fc-olive: #393A10;
            --fc-burgundy: #7D1538;
            --fc-teal: #00A6A6;
            --fc-text: #2B2D42;

            --bs-body-bg: var(--fc-background);
            --bs-body-color: var(--fc-text);
            --bs-body-color-rgb: 43, 45, 66;
            --bs-dark: var(--fc-text);
            --bs-dark-rgb: 43, 45, 66;
            --bs-success: var(--fc-green);
            --bs-success-rgb: 67, 100, 54;
            --bs-primary: var(--fc-teal);
            --bs-primary-rgb: 0, 166, 166;
            --bs-secondary: var(--fc-surface);
            --bs-secondary-rgb: 201, 183, 156;
            --bs-secondary-bg: var(--fc-surface);
            --bs-secondary-bg-subtle: var(--fc-surface);
            --bs-light: var(--fc-background);
            --bs-light-rgb: 241, 224, 197;
            --bs-danger: var(--fc-accent);
            --bs-danger-rgb: 188, 44, 26;
            --bs-warning: var(--fc-accent);
            --bs-warning-rgb: 188, 44, 26;
            --bs-info: var(--fc-teal);
            --bs-info-rgb: 0, 166, 166;
            --bs-link-color: var(--fc-accent);
            --bs-link-hover-color: var(--fc-burgundy);
            --bs-border-color: #A99A80;
            --bs-secondary-color: rgba(43, 45, 66, 0.75);
        }

        .bg-white {
            background-color: var(--fc-surface) !important;
        }

        .bg-dark {
            background-color: var(--fc-green) !important;
        }

        .bg-warning {
            background-color: var(--fc-accent) !important;
            color: #fff !important;
        }

        .badge.bg-success {
            background-color: var(--fc-olive) !important;
        }

        .badge.bg-secondary {
            background-color: var(--fc-surface) !important;
            color: var(--fc-text) !important;
        }

        .card {
            --bs-card-bg: var(--fc-surface);
            --bs-card-border-color: #A99A80;
        }

        .table {
            --bs-table-bg: var(--fc-background);
            --bs-table-color: var(--fc-text);
            --bs-table-border-color: rgba(57, 58, 16, 0.2);
            --bs-table-striped-bg: rgba(201, 183, 156, 0.4);
            --bs-table-striped-color: var(--fc-text);
            --bs-table-hover-bg: rgba(0, 166, 166, 0.12);
            --bs-table-hover-color: var(--fc-text);
        }

        .table.bg-white {
            background-color: var(--fc-background) !important;
        }

        .table thead th,
        .table-success {
            --bs-table-color: var(--fc-background);
            --bs-table-bg: var(--fc-olive);
            --bs-table-border-color: rgba(241, 224, 197, 0.25);
            --bs-table-striped-bg: #4D4E28;
            --bs-table-striped-color: var(--fc-background);
            --bs-table-hover-bg: #4D4E28;
            --bs-table-hover-color: var(--fc-background);
            color: var(--fc-background);
        }

        .table thead th {
            background-color: var(--fc-olive);
        }

        .auth-form .form-control,
        .auth-form .form-select {
            background-color: var(--fc-background);
            color: var(--fc-text);
            transition: none;
        }

        .auth-form .form-control:focus,
        .auth-form .form-select:focus {
            background-color: var(--fc-background);
            border-color: var(--fc-green);
            box-shadow: 0 0 0 0.25rem rgba(67, 100, 54, 0.2);
            color: var(--fc-text);
        }

        .auth-form input.form-control:-webkit-autofill,
        .auth-form input.form-control:-webkit-autofill:hover,
        .auth-form input.form-control:-webkit-autofill:focus,
        .auth-form select.form-select:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px var(--fc-background) inset;
            -webkit-text-fill-color: var(--fc-text);
            caret-color: var(--fc-text);
            transition: none;
        }

        .order-items-scroll {
            max-height: 260px;
        }

        .btn-success {
            --bs-btn-color: #fff;
            --bs-btn-bg: var(--fc-green);
            --bs-btn-border-color: var(--fc-green);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #354F2B;
            --bs-btn-hover-border-color: #354F2B;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #2D4425;
            --bs-btn-active-border-color: #2D4425;
        }

        .btn-danger {
            --bs-btn-color: #fff;
            --bs-btn-bg: var(--fc-accent);
            --bs-btn-border-color: var(--fc-accent);
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: var(--fc-burgundy);
            --bs-btn-hover-border-color: var(--fc-burgundy);
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #65112D;
            --bs-btn-active-border-color: #65112D;
        }

        .btn-light {
            --bs-btn-color: var(--fc-text);
            --bs-btn-bg: var(--fc-background);
            --bs-btn-border-color: var(--fc-background);
            --bs-btn-hover-color: var(--fc-text);
            --bs-btn-hover-bg: var(--fc-surface);
            --bs-btn-hover-border-color: var(--fc-surface);
        }

        .btn-outline-primary {
            --bs-btn-color: var(--fc-text);
            --bs-btn-border-color: var(--fc-teal);
            --bs-btn-hover-color: var(--fc-text);
            --bs-btn-hover-bg: rgba(0, 166, 166, 0.12);
            --bs-btn-hover-border-color: var(--fc-teal);
            --bs-btn-active-color: var(--fc-text);
            --bs-btn-active-bg: rgba(0, 166, 166, 0.2);
            --bs-btn-active-border-color: var(--fc-teal);
        }

        .btn-outline-danger {
            --bs-btn-color: var(--fc-burgundy);
            --bs-btn-border-color: var(--fc-burgundy);
            --bs-btn-hover-color: var(--fc-background);
            --bs-btn-hover-bg: var(--fc-burgundy);
            --bs-btn-hover-border-color: var(--fc-burgundy);
            --bs-btn-active-color: var(--fc-background);
            --bs-btn-active-bg: #65112D;
            --bs-btn-active-border-color: #65112D;
        }

        .btn-outline-light {
            --bs-btn-color: var(--fc-background);
            --bs-btn-border-color: var(--fc-background);
            --bs-btn-hover-color: var(--fc-text);
            --bs-btn-hover-bg: var(--fc-background);
            --bs-btn-hover-border-color: var(--fc-background);
        }

        .alert-info {
            --bs-alert-bg: rgba(0, 166, 166, 0.12);
            --bs-alert-color: var(--fc-text);
            --bs-alert-border-color: rgba(0, 166, 166, 0.4);
        }

        .alert-danger {
            --bs-alert-bg: rgba(125, 21, 56, 0.1);
            --bs-alert-color: var(--fc-text);
            --bs-alert-border-color: rgba(125, 21, 56, 0.35);
        }

        .alert-secondary {
            --bs-alert-bg: var(--fc-surface);
            --bs-alert-color: var(--fc-text);
            --bs-alert-border-color: #A99A80;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100 bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php?page=welcome">
                <img src="assets/freshcartLogo2.jpeg"
                    alt="FreshCart"
                    width="44"
                    height="44"
                    class="rounded-3"
                    style="object-fit: cover;">
                FreshCart
            </a>

            <!-- tlačítko "hamburger", které se zobrazí jen na mobilu -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'home' ? $activeNavClasses : '' ?>"
                            href="index.php?page=home"
                            <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>>Produkty</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'about' ? $activeNavClasses : '' ?>"
                            href="index.php?page=about"
                            <?= $activePage === 'about' ? 'aria-current="page"' : '' ?>>O nás</a>
                    </li>

                    <?php if ($currentUser && in_array($currentUser['role'], ['admin', 'superadmin'], true)): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= in_array($activePage, ['admin', 'admin-user-edit'], true) ? $activeNavClasses : '' ?>"
                                href="index.php?page=admin"
                                <?= in_array($activePage, ['admin', 'admin-user-edit'], true) ? 'aria-current="page"' : '' ?>>Správa uživatelů</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($currentUser && $currentUser['role'] === 'superadmin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'superadmin' ? $activeNavClasses : '' ?>"
                                href="index.php?page=superadmin"
                                <?= $activePage === 'superadmin' ? 'aria-current="page"' : '' ?>>Superadmin</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($currentUser && $currentUser['role'] === 'supplier'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= in_array($activePage, ['supplier', 'supplier-product-form'], true) ? $activeNavClasses : '' ?>"
                                href="index.php?page=supplier"
                                <?= in_array($activePage, ['supplier', 'supplier-product-form'], true) ? 'aria-current="page"' : '' ?>>Moje produkty</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'supplier-orders' ? $activeNavClasses : '' ?>"
                                href="index.php?page=supplier-orders"
                                <?= $activePage === 'supplier-orders' ? 'aria-current="page"' : '' ?>>Objednávky</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'supplier-statistics' ? $activeNavClasses : '' ?>"
                                href="index.php?page=supplier-statistics"
                                <?= $activePage === 'supplier-statistics' ? 'aria-current="page"' : '' ?>>Statistiky</a>
                        </li>
                    <?php endif; ?>

                    <?php if ($currentUser && $currentUser['role'] === 'consumer'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'cart' ? $activeNavClasses : '' ?>"
                                href="index.php?page=cart"
                                <?= $activePage === 'cart' ? 'aria-current="page"' : '' ?>>
                                Košík <span class="badge bg-light text-success"><?= (int) $cartCount ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'orders' ? $activeNavClasses : '' ?>"
                                href="index.php?page=orders"
                                <?= $activePage === 'orders' ? 'aria-current="page"' : '' ?>>Moje objednávky</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2">
                    <?php if ($currentUser): ?>
                        <span class="navbar-text text-white">
                            <?= htmlspecialchars($currentUser['name']) ?>
                            (<?= htmlspecialchars($roleNames[$currentUser['role']] ?? '') ?>)
                        </span>
                        <form method="post" action="index.php?page=logout" class="m-0">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                            <button type="submit" class="btn btn-outline-light btn-sm">Odhlásit</button>
                        </form>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm" href="index.php?page=login">Přihlášení</a>
                        <a class="btn btn-light btn-sm" href="index.php?page=register">Registrace</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <?php if ($flash): ?>
            <div class="alert alert-info border-start border-5 border-info shadow-sm" role="alert">
                <?= htmlspecialchars($flash) ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="bg-dark text-light text-center py-3 mt-auto">
        <small>FreshCart - Vytvořeno studentem FAV</small>
    </footer>

    <!-- JavaScript Bootstrapu, bez něj by hamburger menu na mobilu nefungovalo -->
    <script src="assets/bootstrap/bootstrap.bundle.min.js"></script>
</body>

</html>