<?php

declare(strict_types=1);

use Illuminate\Support\Str;
use Modules\Processing\Enums\ProcessingOrderStatusEnum;
use Modules\Processing\Filament\Resources\ProcessingOrderResource;
use Modules\Processing\Models\ProcessingOrder;
use Modules\Processing\Tests\TestCase;
use Modules\Xot\Tests\Support\GlobalSearchProbe;

uses(TestCase::class);

/*
 * Ricerca globale degli ordini di lavorazione per codice, con macchina e stato nei dettagli.
 * Vedi Modules/Xot/docs/wiki/filament-panel-features.md (Ricerca globale).
 */

beforeEach(function (): void {
    app()->setLocale('it');
});

it('finds a processing order by code, with machine and status', function (): void {
    $order = ProcessingOrder::factory()->create(['code' => 'PO-TEST-'.Str::upper(Str::random(6))]);
    ProcessingOrder::factory()->create();

    $results = GlobalSearchProbe::search(ProcessingOrderResource::class, 'processing::admin', $order->code);

    expect($results)->toHaveCount(1)
        ->and($results[0]->title)->toBe($order->code)
        ->and($results[0]->url)->toContain('/processing-orders/'.$order->id)
        ->and($results[0]->details)->toBe([
            'Macchina' => $order->machine->name,
            'Stato' => ProcessingOrderStatusEnum::DRAFT->getLabel(),
        ]);
});
