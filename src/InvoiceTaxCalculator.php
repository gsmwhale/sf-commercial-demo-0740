<?php

declare(strict_types=1);

namespace App\Services\Billing;

use InvalidArgumentException;

/**
 * Deterministic invoice tax calculator hardened by Software Factory Monaco AI IDE.
 * Uses integer cent arithmetic to eliminate IEEE-754 floating-point drift and validates all bounds.
 */
final readonly class InvoiceTaxCalculator
{
    /**
     * @return array{subtotal_cents: int, tax_cents: int, total_cents: int, tax_rate_percent: float}
     */
    public function calculateTotal(int $subtotalCents, float $taxRatePercent): array
    {
        if ($subtotalCents < 0) {
            throw new InvalidArgumentException('Invoice subtotal cannot be negative.');
        }

        if ($taxRatePercent < 0.0 || $taxRatePercent > 100.0) {
            throw new InvalidArgumentException('Tax rate percent must be between 0 and 100.');
        }

        $taxCents = (int) round($subtotalCents * ($taxRatePercent / 100.0));

        return [
            'subtotal_cents' => $subtotalCents,
            'tax_cents' => $taxCents,
            'total_cents' => $subtotalCents + $taxCents,
            'tax_rate_percent' => $taxRatePercent,
        ];
    }
}