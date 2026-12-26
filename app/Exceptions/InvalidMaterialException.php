<?php

declare(strict_types=1);

namespace Modules\Processing\Exceptions;

use Modules\Processing\Models\ProcessingOrder;
use Modules\Warehouse\Models\StockUnit;
use Modules\Xot\Actions\Number\FormatNumberAction;

/**
 * Quantità o unità non valide per un input/output dell'ordine.
 */
final class InvalidMaterialException extends ProcessingException
{
    public static function nonPositiveQuantity(float $kg): self
    {
        return new self(self::translated('non_positive_quantity', ['kg' => app(FormatNumberAction::class)->execute($kg, FormatNumberAction::KG_MAX_DECIMALS)]));
    }

    public static function exceedsAvailable(StockUnit $unit, float $requestedKg, float $availableKg): self
    {
        return new self(self::translated('exceeds_available', [
            'code' => $unit->code,
            'requested' => app(FormatNumberAction::class)->execute($requestedKg, FormatNumberAction::KG_MAX_DECIMALS),
            'available' => app(FormatNumberAction::class)->execute($availableKg, FormatNumberAction::KG_MAX_DECIMALS),
        ]));
    }

    public static function unitIsOwnOutput(ProcessingOrder $order, StockUnit $unit): self
    {
        return new self(self::translated('unit_is_own_output', [
            'code' => $unit->code,
            'order' => $order->code,
        ]));
    }

    public static function unitNotFound(string $code): self
    {
        return new self(self::translated('unit_not_found', ['code' => $code]));
    }

    public static function emptyInputs(): self
    {
        return new self(self::translated('empty_inputs'));
    }
}
