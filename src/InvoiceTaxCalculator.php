<?php

namespace App\Services\Billing;

class InvoiceTaxCalculator
{
    // BUG 1: Missing strict types & negative subtotal validation
    // BUG 2: Floating-point precision loss & unguarded >100% tax rate
    public function calculateTotal($subtotal, $taxRatePercent)
    {
        $tax = $subtotal * ($taxRatePercent / 100);
        return $subtotal + $tax;
    }
}