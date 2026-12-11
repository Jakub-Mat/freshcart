<?php /** @var array|null $currentUser */ ?>
<div class="bg-success text-white rounded-3 p-4 p-md-5 mb-5 text-center">
    <img src="assets/freshcartLogo2.jpeg"
        alt="FreshCart"
        width="96"
        height="96"
        class="d-block mx-auto mb-3 rounded-4"
        style="object-fit: cover;">
    <h1 class="display-5 fw-bold">
        <?php if ($currentUser): ?>
            Vítejte zpět, <?= htmlspecialchars($currentUser['name']) ?>!
        <?php else: ?>
            Vítejte ve FreshCartu
        <?php endif; ?>
    </h1>
    <p class="lead mb-4">Čerstvé potraviny od místních dodavatelů přímo k vám domů.</p>

    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="index.php?page=home" class="btn btn-light btn-lg">Prohlédnout produkty</a>
        <?php if (!$currentUser): ?>
            <a href="index.php?page=register" class="btn btn-outline-light btn-lg">Registrace</a>
            <a href="index.php?page=login" class="btn btn-outline-light btn-lg">Přihlášení</a>
        <?php endif; ?>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Vyberte si</h5>
                <p class="card-text">Projděte nabídku potravin od různých dodavatelů a vložte je do košíku.</p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Objednejte</h5>
                <p class="card-text">Objednávka se sama rozdělí podle dodavatelů a historii najdete ve svém účtu.</p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 shadow-sm text-center">
            <div class="card-body">
                <h5 class="card-title text-success">Prodávejte</h5>
                <p class="card-text">Jste dodavatel? Zaregistrujte se, po schválení přidávejte produkty a vyřizujte objednávky.</p>
            </div>
        </div>
    </div>
</div>