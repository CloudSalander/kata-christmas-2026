<?php

class Lottery {

    const N = 5;

    private string $winningNumber;
    private array $purchasedNumbers;
    private array $winningNumbers;

    public function __construct() {
        $this->winningNumber = $this->generateNumber();
        $this->purchasedNumbers = [];
        $this->winningNumbers = [];
    }

    public function buyNumber(): void {
        $number = $this->generateNumber();
        while(in_array($number,$this->purchasedNumbers)) {
            $number = $this->generateNumber();
        }
        array_push($this->purchasedNumbers,$number);
    }

    private function generateNumber(): string {
        $number = "";
        for($i = 0; $i < self::N; ++$i) {
            $number .= random_int(0,9);
        }
        return $number;
    }

    private function checkNumbers(): void {
        
    }
}