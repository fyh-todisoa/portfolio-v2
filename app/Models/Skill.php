<?php

namespace App\Models;

/**
 * Modèle Skill — compétences professionnelles
 */
class Skill
{
    private array $skills;

    public function __construct()
    {
        $this->skills = require BASE_PATH . '/config/skills.php';
    }

    public function getAll(): array
    {
        return $this->skills;
    }

    public function getById(string $id): ?array
    {
        foreach ($this->skills as $skill) {
            if ($skill['id'] === $id) {
                return $skill;
            }
        }
        return null;
    }
}
