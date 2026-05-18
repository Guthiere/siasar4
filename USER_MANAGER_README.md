# UserManager Component Documentation

## Overview

The `UserManager` component is a comprehensive Livewire single-file component that provides a complete user management interface with the following features:

- **User DataTable**: Display all users with pagination, search, and sorting capabilities
- **Role Assignment**: Assign roles to users via a modal dialog
- **Permission Management**: Assign permissions to roles via a modal dialog
- **Role Management View**: Display all roles with their assigned permissions

## Features

### User Management
- **Search**: Filter users by name or email with live debounce
- **Sort**: Click column headers to sort by name or email
- **Pagination**: Navigate through pages of users (10 per page)
- **Assign Roles**: Open a modal to assign multiple roles to a user
- **Delete Users**: Remove users from the system

### Role & Permission Management
- **View Roles**: See all available roles in the system
- **View Permissions**: See all permissions assigned to each role
- **Assign Permissions**: Open a modal to assign multiple permissions to a role
- **Sync Roles/Permissions**: Automatically update role and permission assignments

## Usage

### Display the Component

En cualquier template Blade, incluye el componente usando una de estas opciones:

**Opción 1: Tag Livewire (Recomendado)**
```blade
<livewire:user-manager />
```

**Opción 2: Tag Blade Component**
```blade
<x-user-manager />
```

### Component Location

- **File (Livewire tag)**: `resources/views/components/user-manager.blade.php`
- **File (Blade tag)**: `resources/views/components/user-manager.blade.php`
- **Type**: Single-file Livewire component (SFC)

## Roles

The seeder creates the following roles:

1. **Super Admin** - Full access to all permissions
2. **Admin** - Management and administration permissions
3. **encuestador** - Survey creation and management
4. **validador** - Survey validation permissions
5. **supervisor** - Supervision and approval permissions

## Permissions

The seeder creates the following permissions:

- `view users`
- `create users`
- `edit users`
- `delete users`
- `assign roles`
- `assign permissions`
- `view roles`
- `create roles`
- `edit roles`
- `delete roles`
- `view permissions`
- `manage surveys`
- `validate surveys`
- `approve surveys`
- `view reports`
- `export data`

## Role-Permission Matrix

### Super Admin
- All permissions

### Admin
- view users, create users, edit users, delete users
- assign roles, assign permissions
- view roles, edit roles, view permissions
- manage surveys, validate surveys
- view reports, export data

### encuestador
- manage surveys, view reports

### validador
- validate surveys, view reports

### supervisor
- manage surveys, validate surveys, approve surveys
- view reports, export data

## Seeding

To seed the database with roles and permissions:

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

Or seed everything:

```bash
php artisan db:seed
```

The seeder creates:
- All defined permissions
- All 5 roles
- Assigns permissions to roles appropriately
- Creates a Super Admin test user with email `superadmin@example.com`
- Creates 10 additional test users

## Database Schema

The component uses the Spatie Permission package which creates the following tables:

- `permissions` - Available permissions
- `roles` - Available roles
- `role_has_permissions` - Role-permission assignments
- `model_has_roles` - User-role assignments
- `model_has_permissions` - Direct user permissions (rarely used)

## Component Methods

### Public Methods

#### `setSortBy(string $column): void`
Toggle sorting by a column. If already sorting by this column, reverses the direction.

#### `openAssignRolesModal(User $user): void`
Open the modal to assign roles to a user.

#### `saveRoles(): void`
Save the selected roles for the currently selected user.

#### `openAssignPermissionsModal(Role $role): void`
Open the modal to assign permissions to a role.

#### `savePermissions(): void`
Save the selected permissions for the currently selected role.

#### `deleteUser(User $user): void`
Delete a user from the system.

### Computed Properties

#### `users`
Returns paginated users filtered by search term and sorted accordingly.

#### `roles`
Returns all available roles.

#### `allPermissions`
Returns all available permissions.

## Component Properties

### Public Properties

- `string $search` - Current search query
- `string $sortBy` - Column to sort by (default: 'name')
- `string $sortDirection` - Sort direction 'asc' or 'desc'
- `bool $showAssignRolesModal` - Toggle role assignment modal
- `bool $showAssignPermissionsModal` - Toggle permission assignment modal
- `?User $selectedUser` - Currently selected user
- `?Role $selectedRole` - Currently selected role
- `array $selectedRoles` - Selected role IDs for assignment
- `array $selectedPermissions` - Selected permission IDs for assignment

## Styling

The component uses Flux UI components with Tailwind CSS styling:

- **Buttons**: `flux:button` with variants (primary, subtle, danger)
- **Modals**: `flux:modal` for dialogs
- **Badges**: `flux:badge` for role/permission display
- **Input**: `flux:input` for search field
- **Checkboxes**: `flux:checkbox` for role/permission selection
- **Icons**: Heroicons (arrow-up, arrow-down, pencil, trash, magnifying-glass)

## Testing

Run the component tests:

```bash
php artisan test tests/Feature/UserManagerTest.php
```

Tests verify:
- Component rendering
- Search functionality
- Sorting functionality
- Modal operations
- Role assignment
- Permission assignment
- User deletion

## Requirements

- Laravel 13.x
- Livewire 4.x
- Flux UI 2.x
- Spatie Laravel Permission 7.x

## Notes

- The component requires authentication (uses `$this->actingAs()` pattern)
- Permission cache is automatically flushed when permissions/roles are modified
- Pagination is reset when search is updated
- All form data is validated before saving
