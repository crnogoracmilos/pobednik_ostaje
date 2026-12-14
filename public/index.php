<?php
session_start();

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

if (($_POST["ekipa"] ?? "") === "A") {
    $ekipaA["poeni"]++;
    $_SESSION['poeniA'] = $ekipaA['poeni'];
} elseif (($_POST["ekipa"] ?? "") === "B") {
    $ekipaB["poeni"]++;
    $_SESSION['poeniB'] = $ekipaB['poeni'];
}

$poruka = koVodi($ekipaA['poeni'], $ekipaB['poeni']);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Location: /", true, 303);
    exit;
}

?>

<h1>Pobednik ostaje</h1>

<p><?= $ekipaA['ime'] ?> VS <?= $ekipaB['ime'] ?></p>
<p>Rezultati: <?= $ekipaA['poeni'] ?> : <?= $ekipaB['poeni'] ?></p>
<p><?= $poruka ?></p>

<form method = "post">
    <button type="submit" name="ekipa" value="A">Dodaj poen ekipi A</button>
    <button type="submit" name="ekipa" value="B">Dodaj poen ekipi B</button>
</form>
