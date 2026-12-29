<?php
//NAME : DAVID APPIAGYEI
// ID : 22443142
// QUESTION : 3
declare(strict_types = 1);

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}

?>
