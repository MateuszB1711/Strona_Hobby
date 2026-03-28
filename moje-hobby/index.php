<?php include 'funkcje.php'; ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Królowie Polski - Poczet Monarchów</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
<div class="container">
    <h1> Królowie Polski: Chwała i Dziedzictwo 👑</h1>

    <?php generuj_menu('index.php'); ?>

    <p class="powitanie"><?php echo generuj_powitanie(); ?></p>

    <h2>Wprowadzenie do Pocztu Monarchów</h2>
    <p>Wielcy władcy kształtowali granice, prawo i kulturę Rzeczypospolitej. Poczet Monarchów Polskich to opowieść o ponad tysiącu lat historii. Nasza strona ma za zadanie zaprezentować najważniejsze postacie i ich wkład w polską historię.</p>

    <h2>Najważniejsze Dynastie</h2>
    <p>Kierunek rozwoju państwa wyznaczały potężne rody. Skorzystaj z menu, aby poznać je bliżej:</p>
    <ul>
        <li>**Piastowie:** Fundatorzy państwa polskiego, przyjęcie chrztu.</li>
        <li>**Jagiellonowie:** Złoty Wiek Polski, unia z Litwą i potęga na wschodzie.</li>
        <li>**Wazowie:** Szwedzka dynastia, czas wielkich wojen i zapaści.</li>
    </ul>
</div>
</body>
</html>