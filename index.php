<?php
require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Encoding\Encoding;

// Check if form submitted
if (isset($_POST['text']) && !empty(trim($_POST['text']))) {
    $text = trim($_POST['text']);

    // Output directories
    $outputDir = __DIR__ . '/qrcodes';
    if (!file_exists($outputDir)) {
        mkdir($outputDir, 0755, true);
    }

    // File names
    $fileBaseName = 'qr_' . time();
    $pngPath = $outputDir . '/' . $fileBaseName . '.png';
    $svgPath = $outputDir . '/' . $fileBaseName . '.svg';

    // Generate PNG
    $pngResult = new Builder(
        new PngWriter(),
        [],
        false,
        $text,
        new Encoding('UTF-8'),
        ErrorCorrectionLevel::High
    );
    $pngResult = $pngResult->build();
    $pngResult->saveToFile($pngPath);

    // Generate SVG
    $svgResult = new Builder(
        new SvgWriter(),
        [],
        false,
        $text,
        new Encoding('UTF-8'),
        ErrorCorrectionLevel::High
    );
    $svgResult = $svgResult->build();
    $svgResult->saveToFile($svgPath);

    echo "<h3>QR Codes Generated Successfully!</h3>";
    echo "<p>Text: <strong>" . htmlspecialchars($text) . "</strong></p>";
    echo "<p><a href='qrcodes/" . basename($pngPath) . "' download>Download PNG</a></p>";
    echo "<p><a href='qrcodes/" . basename($svgPath) . "' download>Download SVG</a></p>";
    echo "<hr><img src='qrcodes/" . basename($pngPath) . "' alt='QR Code'>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Text to QR Code Generator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f7f7f7; }
        form { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);padding:20px }
        input[type=text] { padding: 10px; margin: 10px 0; display: block; width: calc(100% - 20px); }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

<h2>Convert Text to QR Code (SVG & PNG)</h2>
<form method="post">
    <div>
        <label for="text">Enter text or URL:</label>
        <input type="text" name="text" id="text" placeholder="Enter text here..." required>
        <button type="submit">Generate QR Code</button>
    </div>
</form>

</body>
</html>

