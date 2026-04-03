<?php

class Game {
    private string $secretWord;
    private int $maxAttempts = 6;
    private array $attempts = [];

    public function __construct(string $secretWord, array $attempts = []) {
        $this->secretWord = strtoupper($secretWord);
        $this->attempts = $attempts;
    }

    public function getSecretWord(): string {
        return $this->secretWord;
    }

    public function getFirstLetter(): string {
        return $this->secretWord[0];
    }

    public function getAttempts(): array {
        return $this->attempts;
    }

    public function getMaxAttempts(): int {
        return $this->maxAttempts;
    }

    public function addAttempt(string $word): array {
        $word = strtoupper($word);
        $result = $this->checkWord($word);
        $this->attempts[] = $result;
        return $result;
    }

    public function isWon(): bool {
        if (empty($this->attempts)) return false;
        $last = end($this->attempts);
        return $last['word'] === $this->secretWord;
    }

    public function isLost(): bool {
        return count($this->attempts) >= $this->maxAttempts && !$this->isWon();
    }

    private function checkWord(string $word): array {
        $len = strlen($this->secretWord);
        $word = str_pad($word, $len, ' ');
        $letters = [];

        for ($i = 0; $i < $len; $i++) {
            $char = $word[$i];
            $status = 'wrong';

            if ($char === $this->secretWord[$i]) {
                $status = 'correct';
            } elseif (strpos($this->secretWord, $char) !== false) {
                $status = 'misplaced';
            }

            $letters[] = [
                'char' => $char,
                'status' => $status
            ];
        }

        return [
            'word' => $word,
            'letters' => $letters
        ];
    }
}