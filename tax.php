<?php
// 1. Variables Creation
$phoneModel = "iPhone 15 Pro"; // String
$basePrice = 350000;          // Integer/Float
$isImported = true;           // Boolean (true matlab tax lagega)

// 2. Logic: If...Else for PTA Tax
if ($isImported) {
    // 20% PTA Tax calculation
    $taxAmount = $basePrice * 0.20;
    $finalPrice = $basePrice + $taxAmount;
} else {
    // No tax if not imported
    $taxAmount = 0;
    $finalPrice = $basePrice;
}

// 3. Output with HTML styling
echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";
?>