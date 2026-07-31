<?php

use App\Models\Academy\AcademyPayment;
use App\Models\Core\CashSession;
use App\Models\Core\User;
use App\Services\Core\CashService;

it('puede abrir una caja correctamente', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $service = new CashService();
    $sesion = $service->abrirSesion($user->id, 100.00, 'morning', 'Test');

    expect($sesion)->toBeInstanceOf(CashSession::class);
    expect($sesion->status)->toBe('open');
    expect((float) $sesion->opening_amount)->toBe(100.00);
});

it('no permite dos cajas abiertas al mismo tiempo', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $service = new CashService();
    $service->abrirSesion($user->id, 100, 'morning');

    expect(fn () => $service->abrirSesion($user->id, 50, 'afternoon'))
        ->toThrow(\Exception::class, 'Ya existe una sesión de caja abierta.');
});

it('calcula correctamente el efectivo esperado', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $service = new CashService();
    $sesion = $service->abrirSesion($user->id, 100, 'morning');

    AcademyPayment::factory()->create([
        'cash_session_id' => $sesion->id,
        'amount' => 50,
    ]);

    $esperado = $service->calcularEfectivoEsperado($sesion);

    expect($esperado)->toBe(150.00);
});

it('permite cierre forzado con motivo', function () {
    $admin = User::factory()->create(['can_force_close_cash' => true]);
    $operator = User::factory()->create();
    $this->actingAs($admin);

    $service = new CashService();
    $sesion = $service->abrirSesion($operator->id, 100, 'morning');

    $cerrada = $service->cerrarSesion($sesion, 100, null, true, $admin->id, 'Emergencia');

    expect($cerrada->status)->toBe('closed');
    expect($cerrada->force_closed_by)->toBe($admin->id);
    expect($cerrada->force_close_notes)->toBe('Emergencia');
});
