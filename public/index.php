<?php
$pdo = require __DIR__ . "/../src/database.php";
$mecId = 3;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ekipa = $_POST["ekipa"] ?? "";
    $poeni = $_POST["poeni"] ?? "";

    if (in_array($ekipa, ["A", "B"], true) && in_array($poeni, ["1", "2", "3"], true)) {
        $kolona = $ekipa === "A" ? "poeni_a" : "poeni_b";

        $stmt = $pdo->prepare("
            UPDATE mecevi
            SET $kolona = $kolona + :poeni
            WHERE id = :id
        ");
        $stmt->execute([
            "poeni" => (int) $poeni,
            "id" => $mecId
        ]);
    }

    header("Location: /", true, 303);
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.naziv AS ekipa_a, b.naziv AS ekipa_b, m.poeni_a, m.poeni_b
    FROM mecevi m
    JOIN ekipe a ON a.id = m.a_ekipa_id
    JOIN ekipe b ON b.id = m.b_ekipa_id
    WHERE m.id = :id
");
$stmt->execute(["id" => $mecId]);
$mec = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mec) {
    http_response_code(404);
    exit("Meč nije pronađen.");
}

$ekipaA = [
    "ime" => $mec['ekipa_a'],
    "poeni" => $mec['poeni_a'],
];

$ekipaB = [
    "ime" => $mec['ekipa_b'],
    "poeni" => $mec['poeni_b'],
];

function koVodi($ekipaA, $ekipaB) {
    if ($ekipaA['poeni'] > $ekipaB['poeni']) {
        return $ekipaA['ime'] . " vodi";
    } elseif ($ekipaB['poeni'] > $ekipaA['poeni']) {
        return $ekipaB['ime'] . " vodi";
    }

    return "Nerešeno";
}

$poruka = koVodi($ekipaA, $ekipaB);

?>

<h1>Pobednik ostaje</h1>

<p><?= htmlspecialchars($ekipaA['ime']) ?> VS <?= htmlspecialchars($ekipaB['ime']) ?></p>
<p>Rezultati: <?= $ekipaA['poeni'] ?> : <?= $ekipaB['poeni'] ?></p>
<p><?= htmlspecialchars($poruka) ?></p>

<form method="post">
    <?= htmlspecialchars($ekipaA['ime']) ?>
    <input type="hidden" name="ekipa" value="A">
    <button type="submit" name="poeni" value="1">+1</button>
    <button type="submit" name="poeni" value="2">+2</button>
    <button type="submit" name="poeni" value="3">+3</button>
</form>

<form method="post">
    <?= htmlspecialchars($ekipaB['ime']) ?>
    <input type="hidden" name="ekipa" value="B">
    <button type="submit" name="poeni" value="1">+1</button>
    <button type="submit" name="poeni" value="2">+2</button>
    <button type="submit" name="poeni" value="3">+3</button>
</form>
