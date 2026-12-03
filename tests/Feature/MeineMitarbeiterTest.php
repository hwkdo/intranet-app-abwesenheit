<?php

declare(strict_types=1);

use App\Models\Gvp;
use App\Models\User;
use Livewire\Volt\Volt;
use Spatie\Permission\Models\Permission;

beforeEach(function (): void {
    Permission::findOrCreate('see-app-abwesenheit', 'web');
});

test('mitarbeiterliste zeigt nur aktive personen nach nachname', function (): void {
    $gvp = Gvp::factory()->create();
    $vorgesetzter = User::factory()->create([
        'gvp_id' => $gvp->id,
        'vorname' => 'Lea',
        'nachname' => 'Leiter',
        'active' => true,
    ]);
    $vorgesetzter->givePermissionTo('see-app-abwesenheit');
    $gvp->update(['vorgesetzter_id' => $vorgesetzter->id]);

    User::factory()->create([
        'gvp_id' => $gvp->id,
        'vorname' => 'Erika',
        'nachname' => 'Hilcke',
        'active' => false,
    ]);
    User::factory()->create([
        'gvp_id' => $gvp->id,
        'vorname' => 'Anna',
        'nachname' => 'Zimmer',
        'active' => true,
    ]);
    User::factory()->create([
        'gvp_id' => $gvp->id,
        'vorname' => 'Bernd',
        'nachname' => 'Adler',
        'active' => true,
    ]);
    User::factory()->create([
        'gvp_id' => $gvp->id,
        'vorname' => 'Clara',
        'nachname' => 'Müller',
        'active' => true,
    ]);

    Volt::test('apps.abwesenheit.mitarbeiter')
        ->actingAs($vorgesetzter)
        ->assertDontSee('Erika Hilcke')
        ->assertSeeInOrder(['Bernd Adler', 'Clara Müller', 'Anna Zimmer']);
});
