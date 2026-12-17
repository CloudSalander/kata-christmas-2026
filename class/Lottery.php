<?php

class Lottery {

    const N = 5;

    private string $winningNumber;

    public function __construct() {
        $this->winningNumber = $this->generateNumber();
        var_dump($this->winningNumber);
    }

    private function generateNumber(): string {
        $number = "";
        for($i = 0; $i < self::N; ++$i) {
            $number .= random_int(0,9);
        }
        return $number;
    }
}