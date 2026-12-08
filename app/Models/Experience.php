<?php

namespace App\Models;

/**
 * Modèle Experience — parcours professionnel
 */
class Experience
{
    private array $experiences;

    public function __construct()
    {
        $this->experiences = require BASE_PATH . '/config/experiences.php';
    }

    public function getAll(): array
    {
        return array_filter($this->experiences, fn($e) => $e['show'] === true);
    }

    public function getById(string $id): ?array
    {
        foreach ($this->experiences as $exp) {
            if ($exp['id'] === $id) {
                return $exp;
            }
        }
        return null;
    }
}
