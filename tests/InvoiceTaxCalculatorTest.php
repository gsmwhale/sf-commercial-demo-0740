<?php

declare(strict_types=1);

use App\Services\Billing\InvoiceTaxCalculator;

it('calculates exact cent-safe invoice totals', function (): void {
    $calc = new InvoiceTaxCalculator();
    $res = $calc->calculateTotal(1999, 15.0);

    expect($res['subtotal_cents'])->toBe(1999)
        ->and($res['tax_cents'])->toBe(300)
        ->and($res['total_cents'])->toBe(2299);
});

it('rejects negative subtotals and out-of-range tax rates', function (): void {
    $calc = new InvoiceTaxCalculator();

    expect(fn () => $calc->calculateTotal(-100, 10.0))->toThrow(InvalidArgumentException::class)
        ->and(fn () => $calc->calculateTotal(500, 125.0))->toThrow(InvalidArgumentException::class);
});