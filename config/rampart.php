<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Panel routes
    |--------------------------------------------------------------------------
    |
    | Where the Rampart screens live and which middleware protects them. The
    | defaults match the Laravel Livewire starter kit. Every screen is also
    | gated by the "manage_permission" below, on every Livewire request.
    |
    */

    'path' => 'rampart',

    'middleware' => ['web', 'auth', 'verified'],

    /*
    | The Blade layout the screens render inside. The starter kit ships
    | "layouts::app", so Rampart looks like the rest of your app.
    */

    'layout' => 'layouts::app',

    /*
    |--------------------------------------------------------------------------
    | Super admin
    |--------------------------------------------------------------------------
    |
    | The role that can do everything. With "bypass_gate" on, holders pass
    | every Gate check (including #[Authorize] and @can) without needing
    | each permission. Rampart will never let you delete this role or
    | remove it from its last holder.
    |
    */

    'super_admin' => [
        'role' => 'super-admin',
        'bypass_gate' => true,
    ],

    /*
    | The permission that opens the Rampart panel for non-super-admins.
    */

    'manage_permission' => 'rampart.manage',

    /*
    | Roles that can be edited but never renamed or deleted from the panel.
    | The super admin role is always protected.
    */

    'protected_roles' => [],

    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    |
    | The model that holds roles (it must use Spatie's HasRoles trait), the
    | column shown as the user's name, and the columns the search box hits.
    | Null uses the model of your "users" auth provider.
    |
    */

    'user_model' => null,

    'user_name_column' => 'name',

    'user_search_columns' => ['name', 'email'],

    'guard' => 'web',

    /*
    |--------------------------------------------------------------------------
    | Permissions defined in code
    |--------------------------------------------------------------------------
    |
    | Declare your permissions here and run "php artisan rampart:sync". The
    | database then always matches your code, and the panel can show the
    | label and description you wrote. Three forms are accepted:
    |
    |   'posts' => ['view', 'create', 'update', 'delete'],     // posts.view ...
    |   'reports' => ['export' => 'Download reports as CSV'],  // with description
    |   App\Enums\Permission::class,                           // a backed enum
    |
    | An enum case may define label() and description() methods. The part
    | of the name before the separator becomes the group in the matrix.
    |
    */

    'permissions' => [
        // 'posts' => ['view', 'create', 'update', 'delete'],
    ],

    'group_separator' => '.',

    /*
    |--------------------------------------------------------------------------
    | Audit log
    |--------------------------------------------------------------------------
    |
    | Every change made through Rampart (screens and commands) is recorded
    | with who made it and what changed.
    |
    */

    'audit' => [
        'enabled' => true,
        'per_page' => 25,
    ],

    /*
    | Role colours offered in the role editor (Flux badge colours).
    */

    'colors' => ['zinc', 'red', 'orange', 'amber', 'lime', 'green', 'emerald', 'teal', 'cyan', 'sky', 'blue', 'indigo', 'violet', 'purple', 'fuchsia', 'pink', 'rose'],

];
