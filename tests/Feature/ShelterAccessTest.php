<?php

use App\Models\AdoptionApplication;
use App\Models\CareLog;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed();                  // staff, animals, applications, donations
    $this->seed(RoleSeeder::class); // the roles from the Rampart panel
});

function staff(string $name): User
{
    return User::firstWhere('email', "{$name}@example.com");
}

test('volunteers cannot open donations or applications', function () {
    $this->actingAs(staff('emma'));

    $this->get('/donations')->assertForbidden();
    $this->get('/applications')->assertForbidden();
    $this->get('/care-log')->assertOk();
});

test('only people with donations.export can download the CSV', function () {
    $this->actingAs(staff('priya'))->get('/donations/export')->assertForbidden();
    $this->actingAs(staff('marcus'))->get('/donations/export')->assertOk();
});

test('a counselor can review an application but not approve it', function () {
    $application = AdoptionApplication::firstWhere('status', 'new');

    Livewire::actingAs(staff('priya'))
        ->test('pages::applications.index')
        ->call('startReview', $application->id)
        ->assertOk()
        ->call('approve', $application->id)
        ->assertForbidden();

    expect($application->fresh()->status)->toBe('reviewing');
});

test('volunteers can delete their own care logs, but nobody else\'s', function () {
    $own = CareLog::create(['animal_id' => 1, 'user_id' => staff('sam')->id, 'activity' => 'walk', 'logged_at' => now()]);
    $emmas = CareLog::firstWhere('user_id', staff('emma')->id);

    Livewire::actingAs(staff('sam'))
        ->test('pages::care-log')
        ->call('delete', $emmas->id)
        ->assertForbidden();

    Livewire::actingAs(staff('sam'))
        ->test('pages::care-log')
        ->call('delete', $own->id)
        ->assertOk();

    expect(CareLog::find($own->id))->toBeNull()
        ->and(CareLog::find($emmas->id))->not->toBeNull();
});

test('the super admin passes every check', function () {
    expect(staff('dana')->can('donations.export'))->toBeTrue()
        ->and(staff('dana')->can('applications.approve'))->toBeTrue();
});

test('rampart:why explains a denied permission', function () {
    $this->artisan('rampart:why', ['user' => 'emma@example.com', 'permission' => 'donations.view'])
        ->assertFailed();
});
