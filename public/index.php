<?php
$ekipaA = "Ekipa A";
$ekipaB = "Ekipa B";
$poeniA = 0;
$poeniB = 0;

function koVodi($poeniA, $poeniB) {
    if ($poeniA > $poeniB) {
        return "Ekipa A vodi";
    } elseif ($poeniB > $poeniA) {
        return "Ekipa B vodi";
    }

    return "Nerešeno";
}

$poruka = koVodi($poeniA, $poeniB);

?>

<h1>Pobednik ostaje</h1>

<p><?= $ekipaA ?> VS <?= $ekipaB ?></p>
<p>Rezultati: <?= $poeniA ?> : <?= $poeniB ?></p>
<p><?= $poruka ?></p>
