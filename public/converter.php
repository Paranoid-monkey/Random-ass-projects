<?php
require __DIR__ . '/csv_json.php';

$mode = $_POST['mode'] ?? 'csv-to-json';
$input = $_POST['input'] ?? '';
$output = '';
$error = '';
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    try {
        if ($mode === 'csv-to-json') {
            $output = csv_to_json($input);
        } else {
            $output = json_to_csv($input);
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Convert CSV to JSON and JSON to CSV, right in the browser.">
    <title>CSV / JSON Converter &mdash; Random-ass-projects</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="./">
                <span class="brand-mark">RA</span>
                <span class="brand-name">Random-ass-projects</span>
            </a>
            <nav class="site-nav" aria-label="Main navigation">
                <a href="./">Home</a>
                <a href="converter.php">Converter</a>
            </nav>
        </div>
    </header>

    <main id="top">
        <section class="hero converter-hero">
            <div class="container">
                <p class="eyebrow">Tools</p>
                <h1>CSV <span class="accent">&harr;</span> JSON</h1>
                <p class="lead">
                    Paste your data below and convert between CSV and JSON.
                    Everything runs on this page &mdash; nothing is stored.
                </p>
            </div>
            <div class="hero-glow" aria-hidden="true"></div>
        </section>

        <section class="section converter-section">
            <div class="container">
                <form method="post" action="converter.php" class="converter-form">
                    <div class="converter-controls">
                        <label class="converter-toggle">
                            <input type="radio" name="mode" value="csv-to-json"
                                <?= $mode === 'csv-to-json' ? 'checked' : '' ?>>
                            <span>CSV &rarr; JSON</span>
                        </label>
                        <label class="converter-toggle">
                            <input type="radio" name="mode" value="json-to-csv"
                                <?= $mode === 'json-to-csv' ? 'checked' : '' ?>>
                            <span>JSON &rarr; CSV</span>
                        </label>
                    </div>

                    <div class="converter-grid">
                        <div class="converter-panel">
                            <label class="converter-label" for="input">Input</label>
                            <textarea id="input" name="input" spellcheck="false"
                                placeholder="<?= $mode === 'csv-to-json' ? 'name,age,city' . "\n" . 'Alice,30,NYC' : '[{"name":"Alice","age":"30"}]' ?>"><?= h($input) ?></textarea>
                        </div>

                        <div class="converter-panel">
                            <label class="converter-label" for="output">Output</label>
                            <textarea id="output" spellcheck="false" readonly><?= h($output) ?></textarea>
                        </div>
                    </div>

                    <?php if ($error !== ''): ?>
                        <p class="converter-error"><?= h($error) ?></p>
                    <?php endif; ?>

                    <div class="converter-actions">
                        <button type="submit" class="btn btn-primary">Convert</button>
                        <a class="btn btn-ghost" href="converter.php">Clear</a>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>&copy; <?= date('Y') ?> Random-ass-projects</p>
            <p class="footer-note">Made for learning, not for production.</p>
        </div>
    </footer>
</body>
</html>
