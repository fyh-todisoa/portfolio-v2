<?php

namespace App\Models;

/**
 * Modèle Project — réalisations et projets
 */
class Project
{
    private array $projects;

    public function __construct()
    {
        $this->projects = require BASE_PATH . '/config/projects.php';
    }

    public function getAll(): array
    {
        return array_values(
            array_filter($this->projects, fn($p) => $p['show'] === true)
        );
    }

    public function getFeatured(): array
    {
        return array_values(
            array_filter($this->projects, fn($p) => $p['show'] === true && $p['featured'] === true)
        );
    }

    public function getById(string $id): ?array
    {
        foreach ($this->projects as $project) {
            if ($project['id'] === $id) {
                return $project;
            }
        }
        return null;
    }
}
