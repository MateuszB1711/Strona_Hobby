<?php
// ========== USTAWIENIA BAZY DANYCH ==========
// Pamiętaj: Użytkownik to 'root', hasło jest puste (''), baza to 'krolowie'
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'krolowie');
// ===========================================

/**
 * Łączy z bazą danych i zwraca obiekt połączenia
 * @return mysqli|null Obiekt połączenia lub null w razie błędu
 */
function polacz_z_baza() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        // die("Błąd połączenia z bazą danych: " . $conn->connect_error);
        return null;
    }

    $conn->set_charset("utf8mb4");

    return $conn;
}

// =========================================================
// NOWE FUNKCJE DLA KOMENTARZY WĄTKOWYCH
// =========================================================

/**
 * Pobiera i strukturyzuje komentarze w wątki (drzewo).
 * Używa metody "mapowanie rodziców", która jest wydajna.
 * @return array Tablica głównych komentarzy, zagnieżdżonych pod kluczem 'replies'.
 */
function pobierz_komentarze() {
    $conn = polacz_z_baza();
    if (!$conn) {
        return [];
    }

    // Pobierz wszystkie komentarze
    // parent_id = 0 lub NULL to komentarz główny
    $sql = "SELECT id, parent_id, imie, wiadomosc, data_wyslania FROM komentarze ORDER BY data_wyslania ASC";
    $result = $conn->query($sql);

    $comments = []; // Mapa ID => komentarz
    $comment_tree = []; // Finalne drzewo komentarzy głównych

    if ($result && $result->num_rows > 0) {
        // 1. Zbuduj mapę: ID => komentarz z pustym miejscem na odpowiedzi
        while ($row = $result->fetch_assoc()) {
            $comments[$row['id']] = $row;
            $comments[$row['id']]['replies'] = [];
        }

        // 2. Buduj drzewo, umieszczając odpowiedzi w odpowiednich wątkach
        foreach ($comments as $comment) {
            $parent_id = $comment['parent_id'];

            if ($parent_id == 0 || !isset($comments[$parent_id])) {
                // To jest komentarz główny
                $comment_tree[] = &$comments[$comment['id']];
            } else {
                // To jest odpowiedź - dodaj ją do tablicy odpowiedzi rodzica
                $comments[$parent_id]['replies'][] = &$comments[$comment['id']];
            }
        }
    }

    $conn->close();
    return $comment_tree;
}

/**
 * Rekurencyjnie (wywołuje sama siebie) wyświetla komentarze.
 * @param array $comments Tablica komentarzy do wyświetlenia (zwrócona przez pobierz_komentarze).
 * @param int $level Poziom zagnieżdżenia (do stylów).
 */
function wyswietl_komentarze_rekurencyjnie($comments, $level = 0) {

    // Zapewnia, że lista zagnieżdżonych komentarzy ma lewe wcięcie
    echo "<div class='comments-list' style='padding-left: " . ($level * 20) . "px;'>"; // 20px wcięcia na każdy poziom

    foreach ($comments as $comment) {
        // Wyświetlanie pojedynczego komentarza
        echo "<div class='comment'>";
        echo "<h4>" . htmlspecialchars($comment['imie']) . " <small>(". $comment['data_wyslania'] . ")</small></h4>";
        echo "<p>" . nl2br(htmlspecialchars($comment['wiadomosc'])) . "</p>";

        // Przycisk "Odpowiedz" - wywołuje funkcję JavaScript z ID tego komentarza
        echo "<button onclick=\"pokazFormularzOdpowiedzi(" . $comment['id'] . ")\">Odpowiedz</button>";

        // Dynamiczne miejsce na formularz odpowiedzi (na początku jest ukryte)
        echo "<div id='reply-form-" . $comment['id'] . "' class='reply-form' style='display:none;'></div>";

        echo "</div>"; // Koniec div.comment

        // REKURENCJA: Wywołaj funkcję dla odpowiedzi, zwiększając poziom zagnieżdżenia
        if (!empty($comment['replies'])) {
            wyswietl_komentarze_rekurencyjnie($comment['replies'], $level + 1);
        }
    }

    echo "</div>"; // Koniec div.comments-list (dla danego poziomu)
}


/**
 * Generuje HTML menu nawigacyjnego
 * @param string $aktywna_strona Nazwa pliku aktywnej strony (np. 'index.php')
 */
function generuj_menu($aktywna_strona) {
    $menu = [
        "index.php"       => "Strona Główna (Poczet)",
        "piastowie.php"   => "Dynastia Piastów",
        "jagiellonowie.php" => "Dynastia Jagiellonów",
        "wazowie.php"     => "Wazowie i Wolna Elekcja",
        "kontakt.php"     => "Komentarze Królewskie"
    ];

    echo '<nav><ul>';
    foreach ($menu as $plik => $nazwa) {
        $klasa_aktywna = ($plik == $aktywna_strona) ? 'class="active"' : '';
        echo '<li><a ' . $klasa_aktywna . ' href="' . $plik . '">' . $nazwa . '</a></li>';
    }
    echo '</ul></nav>';
}

/**
 * Generuje powitanie z aktualną datą
 */
function generuj_powitanie() {
    date_default_timezone_set('Europe/Warsaw');

    $dzien_tygodnia = [
        'Monday' => 'Poniedziałek', 'Tuesday' => 'Wtorek', 'Wednesday' => 'Środa',
        'Thursday' => 'Czwartek', 'Friday' => 'Piątek', 'Saturday' => 'Sobota',
        'Sunday' => 'Niedziela'
    ];

    $nazwa_dnia = $dzien_tygodnia[date('l')];
    $data = date("d.m.Y");

    echo "<p class=\"powitanie\">Witaj w Rejestrze Królów Polskich. Dziś jest $nazwa_dnia, $data.</p>";
}
?>