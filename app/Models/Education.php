<?php

namespace App\Models;

/**
 * Modèle Education — formation et certifications
 */
class Education
{
    private array $education;

    public function __construct()
    {
        $this->education = [

            'formations' => [
                [
                    'id'           => 'licence-info',
                    'degree'       => 'Licence 2 Informatique',
                    'institution'  => 'Université FJKM Ravelojaona',
                    'location'     => 'Arivonimamo, Madagascar',
                    'period'       => '2023 — En cours',
                    'period_start' => '2023',
                    'period_end'   => 'En cours',
                    'description'  => 'Formation en informatique couvrant les fondamentaux du développement logiciel, des réseaux, de la maintenance informatique et des bases de données.',
                    'mentions'     => [],
                    'icon'         => 'fas fa-university',
                    'color'        => 'terracotta',
                    'show'         => true,
                ],
            ],

            'certifications' => [
                [
                    'id'           => 'stage-cu',
                    'name'         => 'Certificat de Stage',
                    'year'         => '2025',
                    'issuer'       => 'CU Imerintsiatosika',
                    'description'  => 'Stage en tant que Stagiaire Informatique à la Commune Urbaine d\'Imerintsiatosika. Participation à la digitalisation du secteur BIF (Birao Ifoton\'ny Fananan-tany) pour les cartes territoriales.',
                    'credential'   => '/assets/images/certificat-stage.jpg',
                    'icon'         => 'fas fa-award',
                    'color'        => 'terracotta',
                    'show'         => true,
                ],
                [
                    'id'           => 'arduino-2026',
                    'name'         => 'Certification Arduino',
                    'year'         => '2026',
                    'issuer'       => 'TME Education Africa',
                    'description'  => 'Certification en programmation et conception de systèmes embarqués avec Arduino.',
                    'credential'   => '/assets/images/arduino-2026.jpg',
                    'icon'         => 'fas fa-certificate',
                    'color'        => 'terracotta',
                    'show'         => true,
                ],
                [
                    'id'           => 'arduino-2025',
                    'name'         => 'Certification Arduino',
                    'year'         => '2025',
                    'issuer'       => 'TME Education Africa',
                    'description'  => 'Certification en programmation et conception de systèmes embarqués avec Arduino.',
                    'credential'   => '/assets/images/arduino-2025.jpg',
                    'icon'         => 'fas fa-certificate',
                    'color'        => 'beige',
                    'show'         => true,
                ],
            ],

        ];
    }

    public function getFormations(): array
    {
        return array_filter($this->education['formations'], fn($f) => $f['show'] === true);
    }

    public function getCertifications(): array
    {
        return array_filter($this->education['certifications'], fn($c) => $c['show'] === true);
    }

    public function getAll(): array
    {
        return $this->education;
    }
}
