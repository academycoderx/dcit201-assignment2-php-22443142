<?php 
//NAME : DAVID APPIAGYEI
// ID : 22443142
// QUESTION : 3
declare(strict_types = 1);

class CardPayment implements PaymentMethod {
    public function __construct(private string $cardNumber) {}

    public function getName():  string {
        $lastFour = substr($this->cardNumber, -4);
        return "Card (*{$lastFour})";
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }
}

?>
