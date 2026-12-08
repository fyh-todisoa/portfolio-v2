<?php

namespace App\Models;

/**
 * Modèle Profile — données personnelles du candidat
 */
class Profile
{
    private array $data;

    public function __construct()
    {
        $this->data = require BASE_PATH . '/config/profile.php';
    }

    public function getName(): string
    {
        return $this->data['name'];
    }

    public function getTitle(): string
    {
        return $this->data['title'];
    }

    public function getTagline(): string
    {
        return $this->data['tagline'];
    }

    public function getAbout(): array
    {
        return $this->data['about'];
    }

    public function getInfo(): array
    {
        return $this->data['info'];
    }

    public function getPhoto(): string
    {
        return $this->data['photo'];
    }

    public function getCvPath(): string
    {
        return $this->data['cv_path'];
    }

    public function getCvLabel(): string
    {
        return $this->data['cv_label'];
    }

    public function getLanguages(): array
    {
        return $this->data['languages'];
    }

    public function getAll(): array
    {
        return $this->data;
    }
}
