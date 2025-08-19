<?php
// search.php
// Script di ricerca ricorsiva nei file della public_html
// ⚠️ Ricordati di cancellarlo o proteggerlo dopo l’uso!

$term = isset($_GET['term']) ? trim($_GET['term']) : '';
$dir  = __DIR__; // public_html
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ricerca nei file</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        input[type=text] { width: 300px; }
        .result { margin-bottom: 15px; padding: 8px; border: 1px solid #ccc; background: #f9f9f9; }
        .path { font-weight: bold; color: #003366; display: block; margin-bottom: 5px; }
        .line { font-family: monospace; white-space: pre; }
        .highlight { background: yellow; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Ricerca nei file di public_html</h2>
    <form method="get">
        <label>Termine da cercare:
            <input type="text" name="term" value="<?= htmlspecialchars($term) ?>">
        </label>
        <button type="submit">Cerca</button>
    </form>
    <hr>
<?php
if ($term) {
    echo "<p><em>Risultati per: <strong>" . htmlspecialchars($term) . "</strong></em></p>";

    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    $found = false;

    foreach ($rii as $file) {
        if ($file->isDir()) continue;
        $filepath = $file->getPathname();

        // Limitiamo a certi tipi di file (puoi aggiungerne se vuoi)
        if (!preg_match('/\.(php|tpl|html|htm|js|css)$/i', $filepath)) continue;

        $lines = @file($filepath);
        if (!$lines) continue;

        foreach ($lines as $num => $line) {
            if (stripos($line, $term) !== false) {
                $found = true;
                // Evidenzia il termine trovato
                $safeLine = htmlspecialchars($line);
                $highlighted = str_ireplace(
                    $term,
                    "<span class='highlight'>" . htmlspecialchars($term) . "</span>",
                    $safeLine
                );

                echo "<div class='result'>";
                echo "<span class='path'>$filepath</span>";
                echo "<div class='line'>Riga " . ($num+1) . ": $highlighted</div>";
                echo "</div>";
            }
        }
    }

    if (!$found) {
        echo "<p><strong>Nessun risultato trovato.</strong></p>";
    }
}
?>
</body>
</html>
