<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\FaviconGenerator;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Education;

/**
 * Contrôleur principal — page d'accueil (one-page)
 */
class HomeController extends Controller
{
    private function generateFavicon(): void
    {
        $source = PUBLIC_PATH . '/assets/images/profile.png';
        $dest   = PUBLIC_PATH . '/assets/images/favicon-photo.png';

        if (file_exists($dest)) {
            return;
        }

        FaviconGenerator::generate($source, $dest);
    }
    public function index(): void
    {
        // Générer le favicon photo si pas encore créé
        $this->generateFavicon();

        $profile    = new Profile();
        $skill      = new Skill();
        $experience = new Experience();
        $project    = new Project();
        $education  = new Education();

        $appConfig = require BASE_PATH . '/config/app.php';

        $this->render('home/index', [
            'profile'       => $profile->getAll(),
            'skills'        => $skill->getAll(),
            'experiences'   => $experience->getAll(),
            'projects'      => $project->getAll(),
            'featured'      => $project->getFeatured(),
            'formations'    => $education->getFormations(),
            'certifications'=> $education->getCertifications(),
            'seo'           => $appConfig['seo'],
            'page_title'    => $appConfig['seo']['title'],
        ]);
    }
}
