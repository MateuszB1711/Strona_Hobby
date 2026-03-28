<?php
include 'funkcje.php';

$komunikat = "";
$klasa_komunikatu = "error";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Odbiór i czyszczenie danych
    $imie = htmlspecialchars(trim($_POST['imie']));
    $wiadomosc = htmlspecialchars(trim($_POST['wiadomosc']));
    // KLUCZOWE: Odbieramy ID rodzica. 0 oznacza główny komentarz.
    $parent_id = (int)$_POST['parent_id'];

    // Walidacja PHP
    if (!empty($imie) && !empty($wiadomosc)) {

        $conn = polacz_z_baza();

        if ($conn) {
            $imie_db = $conn->real_escape_string($imie);
            $wiadomosc_db = $conn->real_escape_string($wiadomosc);

            // Zapytanie SQL z dodanym polem parent_id
            $sql = "INSERT INTO komentarze (parent_id, imie, wiadomosc) VALUES ('$parent_id', '$imie_db', '$wiadomosc_db')";

            if ($conn->query($sql) === TRUE) {
                $komunikat = "✅ Komentarz został dodany do wątku!";
                $klasa_komunikatu = "success";
            } else {
                $komunikat = "❌ Błąd zapisu SQL: " . $conn->error;
                $klasa_komunikatu = "error";
            }

            $conn->close();

        } else {
            $komunikat = "❌ Krytyczny Błąd: Nie udało się połączyć z bazą danych. Sprawdź XAMPP (MySQL).";
            $klasa_komunikatu = "error";
        }

    } else {
        $komunikat = "⚠️ Należy wypełnić wszystkie pola.";
        $klasa_komunikatu = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Komentarze Królewskie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Księga Komentarzy Królewskich 👑</h1>

    <?php generuj_menu('kontakt.php'); ?>

    <?php if ($komunikat): ?>
        <div class="komunikat <?php echo $klasa_komunikatu; ?>">
            <?php echo $komunikat; ?>
        </div>
    <?php endif; ?>


    <h2>Dodaj Nowy Komentarz Główny</h2>
    <form method="post" action="kontakt.php">
        <input type="hidden" name="parent_id" value="0"> <label for="imie">Imię:</label><br>
        <input type="text" id="imie" name="imie" required placeholder="Szlachetny Jan"><br>

        <label for="wiadomosc">Treść Komentarza:</label><br>
        <textarea id="wiadomosc" name="wiadomosc" rows="4" placeholder="Co myślisz o dynastii..." required></textarea><br><br>

        <input type="submit" value="Dodaj Komentarz">
    </form>

    <hr>

    <h2>Wątki Komentarzy</h2>
    <?php
    $komentarze_w_watkach = pobierz_komentarze();
    if (!empty($komentarze_w_watkach)) {
        wyswietl_komentarze_rekurencyjnie($komentarze_w_watkach);
    } else {
        echo "<p>Brak komentarzy. Bądź pierwszy!</p>";
    }
    ?>

</div>

<script>
    // Szablon formularza odpowiedzi
    const formTemplate = `
            <form method="post" action="kontakt.php" class="reply-form-actual">
                <input type="hidden" name="parent_id" value="">
                <label>Odpowiedź (Imię):</label><br>
                <input type="text" name="imie" required placeholder="Twój Imię"><br>
                <label>Treść Odpowiedzi:</label><br>
                <textarea name="wiadomosc" rows="3" required placeholder="Odpowiedź..."></textarea><br><br>
                <input type="submit" value="Wyślij Odpowiedź">
            </form>
        `;

    function pokazFormularzOdpowiedzi(parentId) {
        // Ukryj wszystkie otwarte formularze, zanim otworzysz nowy
        document.querySelectorAll('.reply-form').forEach(form => {
            form.style.display = 'none';
        });

        const targetDiv = document.getElementById('reply-form-' + parentId);

        if (targetDiv) {
            // Wstawia szablon formularza do elementu i ustawia parent_id na ID komentarza, na który odpowiadamy
            targetDiv.innerHTML = formTemplate;
            targetDiv.querySelector('input[name="parent_id"]').value = parentId;
            targetDiv.style.display = 'block';
        }
    }
</script>
</body>
</html>