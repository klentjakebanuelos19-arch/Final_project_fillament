<?php

use App\Models\Birthday;
use App\Models\User;
use Database\Seeders\BirthdayDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('birthday demo data can be loaded twice without duplicating records or changing existing accounts', function () {
    $admin = User::factory()->create();
    $original = Birthday::factory()->create(['name' => 'Original birthday']);

    $this->seed(BirthdayDemoSeeder::class);
    $this->seed(BirthdayDemoSeeder::class);

    $this->assertDatabaseCount('users', 4);
    $this->assertDatabaseCount('birthdays', 13);
    $this->assertDatabaseCount('birthday_groups', 3);
    $this->assertDatabaseCount('greetings', 8);
    $this->assertDatabaseHas('users', ['id' => $admin->id, 'password' => $admin->password]);
    $this->assertDatabaseHas('birthdays', ['id' => $original->id, 'name' => 'Original birthday', 'birthday_group_id' => null]);
    $lina = Birthday::where('name', 'Lina Reyes')->sole();
    expect($lina->birthdayGroup->name)->toBe('Family');
    expect($lina->greetings()->sole()->sent)->toBeTrue();
});
