<?php

use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

beforeEach(function () {
    // Reset permission cache
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    // Create roles
    Role::create(['name' => 'Super Admin']);
    Role::create(['name' => 'Admin']);
    Role::create(['name' => 'encuestador']);
    Role::create(['name' => 'validador']);
    Role::create(['name' => 'supervisor']);

    // Create permissions
    Permission::create(['name' => 'view users']);
    Permission::create(['name' => 'create users']);
    Permission::create(['name' => 'edit users']);
    Permission::create(['name' => 'delete users']);

    // Create test users
    User::factory(5)->create();
});

test('user manager component renders', function () {
    $user = User::first();
    $this->actingAs($user);

    Livewire::test('user-manager')
        ->assertStatus(200);
});

test('can search users by name', function () {
    $user = User::first();
    $user->update(['name' => 'John Doe']);
    $this->actingAs($user);

    Livewire::test('user-manager')
        ->set('search', 'John')
        ->assertSee('John');
});

test('can search users by email', function () {
    $user = User::first();
    $user->update(['email' => 'john@example.com']);
    $this->actingAs($user);

    Livewire::test('user-manager')
        ->set('search', 'john@')
        ->assertSee('john@example.com');
});

test('can sort users by column', function () {
    $user = User::first();
    $this->actingAs($user);

    Livewire::test('user-manager')
        ->call('setSortBy', 'name')
        ->assertSet('sortBy', 'name')
        ->assertSet('sortDirection', 'asc');
});

test('can toggle sort direction', function () {
    $user = User::first();
    $this->actingAs($user);

    Livewire::test('user-manager')
        ->set('sortBy', 'name')
        ->call('setSortBy', 'name')
        ->assertSet('sortDirection', 'desc');
});

test('can open assign roles modal', function () {
    $user = User::first();
    $this->actingAs($user);

    $targetUser = User::skip(1)->first();

    Livewire::test('user-manager')
        ->call('openAssignRolesModal', $targetUser->id)
        ->assertSet('showAssignRolesModal', true)
        ->assertSet('selectedUser.id', $targetUser->id);
});

test('can assign roles to user', function () {
    $user = User::first();
    $this->actingAs($user);

    $targetUser = User::skip(1)->first();
    $role = Role::where('name', 'Admin')->first();

    Livewire::test('user-manager')
        ->call('openAssignRolesModal', $targetUser->id)
        ->set('selectedRoles', [$role->id])
        ->call('saveRoles')
        ->assertSet('showAssignRolesModal', false);

    expect($targetUser->fresh()->hasRole('Admin'))->toBeTrue();
});

test('can open assign permissions modal', function () {
    $user = User::first();
    $this->actingAs($user);

    $role = Role::first();

    Livewire::test('user-manager')
        ->call('openAssignPermissionsModal', $role->id)
        ->assertSet('showAssignPermissionsModal', true)
        ->assertSet('selectedRole.id', $role->id);
});

test('can assign permissions to role', function () {
    $user = User::first();
    $this->actingAs($user);

    $role = Role::first();
    $permission = Permission::first();

    Livewire::test('user-manager')
        ->call('openAssignPermissionsModal', $role->id)
        ->set('selectedPermissions', [$permission->id])
        ->call('savePermissions')
        ->assertSet('showAssignPermissionsModal', false);

    expect($role->fresh()->hasPermissionTo('view users'))->toBeTrue();
});

test('can delete user', function () {
    $user = User::first();
    $this->actingAs($user);

    $targetUser = User::skip(1)->first();
    $userId = $targetUser->id;

    Livewire::test('user-manager')
        ->call('deleteUser', $userId);

    expect(User::find($userId))->toBeNull();
});

test('computed properties return correct data', function () {
    $user = User::first();
    $this->actingAs($user);

    Livewire::test('user-manager')
        ->assertIsCountable($this->invokeMethod(
            Livewire::test('user-manager')->instance(),
            'users'
        ));
});
