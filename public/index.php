<?php
session_start();

$pdo = require __DIR__ . "/../src/database.php";
$mec = $pdo->query(
    "SELECT poeni_a, poeni_b FROM mecevi WHERE id = 3"
)->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ekipa = $_POST["ekipa"] ?? "";
    $poeni = $_POST["poeni"] ?? "";

    if (in_array($ekipa, ["A", "B"], true) && in_array($poeni, ["1", "2", "3"], true)) {
        $kljuc = "poeni" . $ekipa;
        $_SESSION[$kljuc] = ($_SESSION[$kljuc] ?? 0) + (int) $poeni;
    }

    header("Location: /", true, 303);
    exit;
}

$ekipaA = [
    "ime" => "Ekipa A",
    "poeni" => $_SESSION['poeniA'] ?? 0,
];

$ekipaB = [
    "ime" => "Ekipa B",
    "poeni" => $_SESSION['poeniB'] ?? 0,
];

function koVodi($poeniA, $poeniB) {
    if ($poeniA > $poeniB) {
        return "Ekipa A vodi";
    } elseif ($poeniB > $poeniA) {
        return "Ekipa B vodi";
    }

    return "Nerešeno";
}

$poruka = koVodi($ekipaA['poeni'], $ekipaB['poeni']);

?>

<h1>Pobednik ostaje</h1>

<p><?= $ekipaA['ime'] ?> VS <?= $ekipaB['ime'] ?></p>
<p>Rezultati: <?= $ekipaA['poeni'] ?> : <?= $ekipaB['poeni'] ?></p>
<p><?= $poruka ?></p>

<form method="post">
    <?= $ekipaA['ime'] ?>
    <input type="hidden" name="ekipa" value="A">
    <button type="submit" name="poeni" value="1">+1</button>
    <button type="submit" name="poeni" value="2">+2</button>
    <button type="submit" name="poeni" value="3">+3</button>
</form>

<form method="post">
    <?= $ekipaB['ime'] ?>
    <input type="hidden" name="ekipa" value="B">
    <button type="submit" name="poeni" value="1">+1</button>
    <button type="submit" name="poeni" value="2">+2</button>
    <button type="submit" name="poeni" value="3">+3</button>
</form>
