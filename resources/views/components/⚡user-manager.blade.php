<?php
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

new class extends Component {
    use WithPagination;

    #[Validate('nullable|string|max:255')]
    public string $search = '';

    #[Validate('nullable|string')]
    public string $sortBy = 'name';

    #[Validate('nullable|string')]
    public string $sortDirection = 'asc';

    public bool $showAssignRolesModal = false;
    public bool $showAssignPermissionsModal = false;

    public ?User $selectedUser = null;
    public ?Role $selectedRole = null;

    public array $selectedRoles = [];
    public array $selectedPermissions = [];

    public function mount(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setSortBy(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);
    }

    #[Computed]
    public function roles()
    {
        return Role::all();
    }

    #[Computed]
    public function allPermissions()
    {
        return Permission::all();
    }

    public function openAssignRolesModal(User $user): void
    {
        $this->selectedUser = $user;
        $this->selectedRoles = $user->roles()->pluck('id')->toArray();
        $this->showAssignRolesModal = true;
    }

    public function saveRoles(): void
    {
        if ($this->selectedUser) {
            $this->selectedUser->syncRoles(
                Role::whereIn('id', $this->selectedRoles)->pluck('name')->toArray()
            );
            $this->showAssignRolesModal = false;
            $this->selectedUser = null;
            $this->selectedRoles = [];
            $this->dispatch('notify', message: 'Roles assigned successfully');
        }
    }

    public function openAssignPermissionsModal(Role $role): void
    {
        $this->selectedRole = $role;
        $this->selectedPermissions = $role->permissions()->pluck('id')->toArray();
        $this->showAssignPermissionsModal = true;
    }

    public function savePermissions(): void
    {
        if ($this->selectedRole) {
            $this->selectedRole->syncPermissions(
                Permission::whereIn('id', $this->selectedPermissions)->pluck('name')->toArray()
            );
            $this->showAssignPermissionsModal = false;
            $this->selectedRole = null;
            $this->selectedPermissions = [];
            $this->dispatch('notify', message: 'Permissions assigned successfully');
        }
    }

    public function deleteUser(User $user): void
    {
        $user->delete();
        $this->dispatch('notify', message: 'User deleted successfully');
    }
};
?>

<div class="space-y-6 p-6">
    <div class="flex items-center justify-between">
        <flux:heading size="lg" level="1">User Manager</flux:heading>
    </div>

    <!-- Search and Filter -->
    <div class="flex gap-4">
        <div class="flex-1">
            <flux:input
                type="text"
                placeholder="Search by name or email..."
                wire:model.live.debounce="search"
                icon="magnifying-glass"
            />
        </div>
    </div>

    <!-- Users DataTable -->
    <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
        <table class="w-full text-sm">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr class="border-b border-zinc-200 dark:border-zinc-700">
                    <th class="px-6 py-3 text-left font-semibold">
                        <button wire:click="setSortBy('name')" class="flex items-center gap-2 hover:text-blue-600">
                            Name
                            @if($sortBy === 'name')
                                <flux:icon icon="{{ $sortDirection === 'asc' ? 'arrow-up' : 'arrow-down' }}" size="sm" />
                            @endif
                        </button>
                    </th>
                    <th class="px-6 py-3 text-left font-semibold">
                        <button wire:click="setSortBy('email')" class="flex items-center gap-2 hover:text-blue-600">
                            Email
                            @if($sortBy === 'email')
                                <flux:icon icon="{{ $sortDirection === 'asc' ? 'arrow-up' : 'arrow-down' }}" size="sm" />
                            @endif
                        </button>
                    </th>
                    <th class="px-6 py-3 text-left font-semibold">Roles</th>
                    <th class="px-6 py-3 text-center font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($this->users as $user)
                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                        <td class="px-6 py-3">{{ $user->name }}</td>
                        <td class="px-6 py-3">{{ $user->email }}</td>
                        <td class="px-6 py-3">
                            <div class="flex flex-wrap gap-2">
                                @forelse($user->roles as $role)
                                    <flux:badge size="sm" variant="outline">{{ $role->name }}</flux:badge>
                                @empty
                                    <span class="text-zinc-400">No roles</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <flux:button
                                    size="sm"
                                    variant="subtle"
                                    icon="pencil"
                                    wire:click="openAssignRolesModal({{ $user->id }})"
                                >
                                    Assign Roles
                                </flux:button>
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    icon="trash"
                                    wire:click="deleteUser({{ $user->id }})"
                                    wire:confirm="Are you sure?"
                                />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-zinc-400">
                            No users found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $this->users->links() }}
    </div>

    <!-- Roles Management Section -->
    <div class="mt-12 border-t border-zinc-200 dark:border-zinc-700 pt-8">
        <flux:heading size="md" level="2" class="mb-6">Manage Role Permissions</flux:heading>

        <div class="overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800">
                    <tr class="border-b border-zinc-200 dark:border-zinc-700">
                        <th class="px-6 py-3 text-left font-semibold">Role</th>
                        <th class="px-6 py-3 text-left font-semibold">Permissions</th>
                        <th class="px-6 py-3 text-center font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse($this->roles as $role)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800">
                            <td class="px-6 py-3 font-medium">{{ $role->name }}</td>
                            <td class="px-6 py-3">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($role->permissions as $permission)
                                        <flux:badge size="sm">{{ $permission->name }}</flux:badge>
                                    @empty
                                        <span class="text-zinc-400">No permissions</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <flux:button
                                    size="sm"
                                    variant="subtle"
                                    icon="pencil"
                                    wire:click="openAssignPermissionsModal({{ $role->id }})"
                                >
                                    Assign Permissions
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-zinc-400">
                                No roles found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Assign Roles Modal -->
    <flux:modal wire:model="showAssignRolesModal">
        <flux:heading>Assign Roles to {{ $selectedUser?->name }}</flux:heading>

        <div class="mt-6 space-y-4">
            @foreach($this->roles as $role)
                <flux:checkbox
                    label="{{ $role->name }}"
                    wire:model="selectedRoles"
                    value="{{ $role->id }}"
                />
            @endforeach
        </div>

        <flux:separator />

        <div class="flex justify-end gap-2">
            <flux:button variant="ghost" wire:click="$set('showAssignRolesModal', false)">
                Cancel
            </flux:button>
            <flux:button wire:click="saveRoles" variant="primary">
                Save Roles
            </flux:button>
        </div>
    </flux:modal>

    <!-- Assign Permissions Modal -->
    <flux:modal wire:model="showAssignPermissionsModal">
        <flux:heading>Assign Permissions to {{ $selectedRole?->name }}</flux:heading>

        <div class="mt-6 space-y-4 max-h-96 overflow-y-auto">
            @foreach($this->allPermissions as $permission)
                <flux:checkbox
                    label="{{ $permission->name }}"
                    wire:model="selectedPermissions"
                    value="{{ $permission->id }}"
                />
            @endforeach
        </div>

        <flux:separator />

        <div class="flex justify-end gap-2">
            <flux:button variant="ghost" wire:click="$set('showAssignPermissionsModal', false)">
                Cancel
            </flux:button>
            <flux:button wire:click="savePermissions" variant="primary">
                Save Permissions
            </flux:button>
        </div>
    </flux:modal>
</div>
