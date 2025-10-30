QR Generator
============

A lightweight PHP-based tool to generate QR codes in SVG and PNG formats. Ideal for embedding links, text, or identifiers into scannable QR graphics.

Features
--------
- Generate QR codes from any text
- Output formats: SVG and PNG
- Built with endroid/qr-code
- Easy to integrate into any PHP project

Installation
------------
Clone the repository:

    git clone https://github.com/nima-shokri/qr-generator.git
    cd qr-generator

Install dependencies via Composer:

    composer install

Usage
-----
Edit and run `index.php` to generate QR codes:

    require 'vendor/autoload.php';

    use Endroid\QrCode\QrCode;
    use Endroid\QrCode\Writer\PngWriter;
    use Endroid\QrCode\Writer\SvgWriter;

    $text = 'https://example.com';
    $qrCode = QrCode::create($text);

    // PNG output
    $pngWriter = new PngWriter();
    $pngWriter->write($qrCode)->saveToFile(__DIR__ . '/output.png');

    // SVG output
    $svgWriter = new SvgWriter();
    $svgWriter->write($qrCode)->saveToFile(__DIR__ . '/output.svg');

Project Structure
-----------------
    qr-generator/
    ├── index.php          # Sample script to generate QR codes
    ├── composer.json      # Dependency definitions
    ├── vendor/            # Composer packages
    └── README.md          # Project documentation

License
-------
This project is licensed under the MIT License.

Contributing
------------
Pull requests are welcome! Feel free to fork the repo and submit improvements or new features.