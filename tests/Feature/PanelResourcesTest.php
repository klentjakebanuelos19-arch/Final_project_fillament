<?php

use App\Filament\Resources\BirthdayGroups\Pages\ManageBirthdayGroups;
use App\Filament\Resources\Birthdays\Pages\CreateBirthday;
use App\Filament\Resources\Birthdays\Pages\ListBirthdays;
use App\Filament\Resources\Greetings\Pages\ManageGreetings;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Birthday;
use App\Models\BirthdayGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['app.env' => 'local', 'app.admin_user_id' => 1]);
});

test('the administrator sees four resources with at least five visible columns each', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/admin/dashboard')->assertOk()->assertSeeText(['Birthdays', 'Birthday Groups', 'Greetings', 'Users'])
        ->assertDontSeeText(['Students', 'Grades', 'Tasks']);

    foreach (['students', 'grades', 'tasks'] as $path) {
        $this->get('/admin/'.$path)->assertNotFound();
    }

    foreach ([ListBirthdays::class, ManageBirthdayGroups::class, ManageGreetings::class, ListUsers::class] as $page) {
        $list = Livewire::test($page)->assertOk();
        expect(count($list->instance()->getTable()->getVisibleColumns()))->toBeGreaterThanOrEqual(5);
    }
});

test('registered members cannot open administrator records', function () {
    $admin = User::factory()->create();
    $this->actingAs(User::factory()->create());

    foreach (['users', 'users/create', "users/{$admin->id}/edit"] as $path) {
        $this->get('/admin/'.$path)->assertForbidden();
    }
    $this->get('/admin/birthdays')->assertOk();
});

test('birthdays can be grouped and greetings tracked without sending messages', function () {
    $this->actingAs(User::factory()->create());
    Livewire::test(ManageBirthdayGroups::class)
        ->callAction('create', data: ['name' => 'Family'])->assertHasNoFormErrors();
    $group = BirthdayGroup::sole();
    Livewire::test(CreateBirthday::class)
        ->fillForm(['name' => 'Ana', 'birth_date' => '1999-03-08', 'birthday_group_id' => $group->id])
        ->call('create')->assertHasNoFormErrors();
    $birthday = $group->birthdays()->sole();
    Livewire::test(ListBirthdays::class)->assertTableColumnStateSet('birthdayGroup.name', 'Family', $birthday);
    Livewire::test(ManageGreetings::class)
        ->callAction('create', data: ['birthday_id' => $birthday->id, 'message' => 'Happy birthday, Ana!'])
        ->assertHasNoFormErrors();
    $greeting = $birthday->greetings()->sole();
    expect($greeting->sent)->toBeFalse();
    Livewire::test(ManageGreetings::class)
        ->assertTableColumnStateSet('birthday.name', 'Ana', $greeting)
        ->callTableAction('edit', $greeting, data: ['sent' => true])->assertHasNoFormErrors();
    expect($greeting->refresh()->sent)->toBeTrue();
    Livewire::test(ManageBirthdayGroups::class)->callTableAction('delete', $group);
    expect(Birthday::sole()->birthday_group_id)->toBeNull();
    $this->assertModelExists($greeting);
});

test('administrators manage accounts without exposing or overwriting stored passwords', function () {
    $admin = User::factory()->create();
    $this->actingAs($admin);
    Livewire::test(EditUser::class, ['record' => $admin->id])->assertActionHidden('delete');
    Livewire::test(CreateUser::class)
        ->fillForm(['name' => 'Mia', 'email' => $admin->email])
        ->call('create')->assertHasFormErrors(['email', 'password'])
        ->fillForm(['email' => 'mia@example.test', 'password' => 'example-password'])
        ->call('create')->assertHasNoFormErrors();

    $member = User::where('email', 'mia@example.test')->sole();
    $hash = $member->password;
    expect(Hash::check('example-password', $hash))->toBeTrue();
    Livewire::test(EditUser::class, ['record' => $member->id])
        ->assertFormSet(['password' => null])
        ->fillForm(['name' => 'Mia Cruz'])->call('save')->assertHasNoFormErrors();
    expect($member->refresh()->password)->toBe($hash);
    $this->get("/admin/users/{$member->id}")->assertOk()->assertSeeText('Mia Cruz')->assertDontSee($hash);
    Livewire::test(EditUser::class, ['record' => $member->id])->callAction('delete');
    $this->assertModelMissing($member);
});
