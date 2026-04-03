<?php

class WordRepository {
    private string $filePath;

    public function __construct(string $filePath) {
        $this->filePath = $filePath;
    }

    public function getRandomWord(): string {
        $content = file_get_contents($this->filePath);
        $data = json_decode($content, true);

        if (!is_array($data) || empty($data)) {
            throw new Exception("Le fichier JSON est vide ou invalide.");
        }

        // Choisir un objet au hasard
        $randomEntry = $data[array_rand($data)];

        // Récupérer la clé "mot"
        $word = $randomEntry['mot'] ?? null;

        if (!$word) {
            throw new Exception("Format JSON incorrect : clé 'mot' manquante.");
        }

        return strtoupper($word);
    }
}