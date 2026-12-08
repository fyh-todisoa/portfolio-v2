<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Security;
use App\Models\Profile;

/**
 * Contrôleur CV — téléchargement sécurisé
 */
class CvController extends Controller
{
    public function download(): void
    {
        $profile      = new Profile();
        $relativePath = ltrim($profile->getCvPath(), '/\\');
        $docsRoot     = realpath(PUBLIC_PATH . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'documents');
        $cvPath       = realpath(PUBLIC_PATH . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath));

        // Vérification anti-traversal : le fichier doit exister et être dans public/assets/documents
        if ($docsRoot === false || $cvPath === false || !str_starts_with($cvPath, $docsRoot . DIRECTORY_SEPARATOR) || !is_file($cvPath)) {
            $this->redirect(BASE_URL . '?cv_unavailable=1#contact');
            return;
        }

        // Vérification de l'extension (sécurité)
        $ext = strtolower(pathinfo($cvPath, PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $this->redirect(BASE_URL . '#contact');
            return;
        }

        $cvLabel = Security::sanitizeFilename($profile->getCvLabel() ?: 'CV.pdf');
        if (!str_ends_with(strtolower($cvLabel), '.pdf')) {
            $cvLabel .= '.pdf';
        }

        // Headers sécurisés pour le téléchargement
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $cvLabel . '"');
        header('Content-Length: ' . filesize($cvPath));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: public');

        readfile($cvPath);
        exit;
    }
}
