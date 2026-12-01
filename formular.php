<?php
session_start();

if (isset($_POST['jmeno'])) {
    $_SESSION['jmeno'] = $_POST['jmeno'];
}
if (isset($_POST['akce']) && $_POST['akce'] === 'zapomenout') {
    unset($_SESSION['jmeno']);
}
?>
<!DOCTYPE html>
<html lang="cs">

<head>
    <meta charset="UTF-8">
    <title>Formulář</title>
</head>

<body>
    <?php
    if (isset($_SESSION['jmeno'])): ?>
        <p>AHoj, <?= htmlspecialchars($_SESSION['jmeno']) ?>!</p>
    <?php endif; ?>

    <form method="post">
        <label>Jméno: <input type="text" name="jmeno" /> </label>
        <button type="submit">Odeslat</button>
    </form>
    <form method="post">
        <button type="submit" name="akce" value="zapomenout">Zapomenout mě</button>
    </form>
        <br>
    <pre><?php print_r($_POST); ?></pre>
</body>

</html>