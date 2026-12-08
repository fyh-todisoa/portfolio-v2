<?php
/**
 * Script d'optimisation des images en WebP
 * Usage : php scripts/optimize-images.php
 * Nécessite l'extension GD
 */

$imageDir = __DIR__ . '/../public/assets/images';
$converted = 0;
$errors = [];

function convertToWebP(string $source, int $quality = 82): bool
{
    $ext  = strtolower(pathinfo($source, PATHINFO_EXTENSION));
    $dest = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $source);

    if (file_exists($dest)) {
        echo "  SKIP (déjà converti): " . basename($dest) . "\n";
        return true;
    }

    if (!function_exists('imagewebp')) {
        echo "  ERREUR: Extension GD (imagewebp) manquante\n";
        return false;
    }

    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $img = @imagecreatefromjpeg($source);
            break;
        case 'png':
            $img = @imagecreatefrompng($source);
            if ($img) {
                imagepalettetotruecolor($img);
                imagealphablending($img, true);
                imagesavealpha($img, true);
            }
            break;
        default:
            return false;
    }

    if (!$img) {
        return false;
    }

    $result = imagewebp($img, $dest, $quality);
    imagedestroy($img);

    if ($result) {
        $origSize = filesize($source);
        $webpSize = filesize($dest);
        $saving   = $origSize > 0 ? round((1 - $webpSize / $origSize) * 100) : 0;
        echo "  OK: " . basename($source) . " -> " . basename($dest) . " (gain: {$saving}%)\n";
    }

    return $result;
}

echo "=== Optimisation des images en WebP ===\n\n";

$files = glob($imageDir . '/*.{jpg,jpeg,png}', GLOB_BRACE) ?: [];
foreach ($files as $file) {
    echo "Traitement: " . basename($file) . "\n";
    if (convertToWebP($file)) {
        $converted++;
    } else {
        $errors[] = $file;
    }
}

echo "\n=== Terminé: {$converted}/" . count($files) . " image(s) traitée(s) ===\n";
if ($errors) {
    echo "Erreurs: " . implode(', ', array_map('basename', $errors)) . "\n";
}
