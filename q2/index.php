<?php

require_once'Product.php';

function show(string $message): void 
{
    echo $message . "<br>\n";
}

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2030-06-15");
$milk = new FoodItem("Fresh Milk 1L", 25.50, "FD-002", "2020-01-10");
$tv = new ElectronicItem("Samsung TV 43 inch", 3500.00, "EL-001", 24);
$phone = new SmartPhone("Techno Spark 20", 1800.00, "EL-002", 12, 128);

show($rice->getSummary());
show($milk->getSummary());
show($tv->getSummary());
show($phone->getSummary());
show("");

$today = date(Y-m-d);

show("Today: " . $today);
show("Rice expired?". ($rice->isExpired($today)? "Yes": "No"));
show("Milk expired?" . ($milk->isExpired($today)? "Yes": "No"));
show("");

$phone->applyDiscount(10);
show("After 10% discount:");
show($phone->getSummary());
show("");

show("Phone is a Product? " . ($phone instanceof Product? "Yes":"No"));
show("Parent class of SmartPhone: " . get_parent_class($phone));
show("Parent class of ElectronicItem: " . get_parent_class("ElectronicItem"));
