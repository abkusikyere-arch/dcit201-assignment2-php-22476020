<?php

require_once 'PaymentMethod.php';

function show(string $message): void 
{
    echo $message . "<br>\n";
}

$methods = [
    new MobileMoney(Network::MTN, "0234567892"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("Stanbic Bank"),
];

$totalFees = 0;

foreach ($methods as $method){
    show(checkout($method, 200));
    $totalFees += $method->getFee(200);
}

show("");
show("Total fees: GHS " . number_format($totalFees, 2));
show("");

try{
    $invalid = new MobileMoney(Network::Telecel, "12345");
    show("Invalid number was accepted");
}catch(invalidArgumentException $e){
    show("Invalid mobile money number rejected: " .$e->getMessage());
}