
# Filament Users Roles Permissions

![Logo](screenshorts/code-with-sps-154-users-roles-permissions.jpg)

Filament User & Roles & Permissions for Filament v5.

## Requirements

| Package | PHP | Laravel | Filament |
| --- | --- | --- | --- |
| 2.x | 8.3+ | 13 | 5 |
| 1.0.4 – 1.0.5 | 8.2+ | 12 | 4 |
| 1.0.0 – 1.0.3 | 8.2+ | 11+ | 3 |

Filament 4 projects should stay on `^1.0`. Filament 3 projects should pin `1.0.3`:

```shell
composer require cwsps154/users-roles-permissions:1.0.3
```

## Upgrading from 1.x

- Upgrade your application to Filament 5 first, then run `composer require cwsps154/users-roles-permissions:^2.0`.
- `wildside/userstamps` is now `^4.0`, which moved its trait to `Mattiverse\Userstamps\Traits\Userstamps`. If your own models use that trait directly, update the import.

## Installation

Install Using Composer

```shell
composer require cwsps154/users-roles-permissions
```
## Usage/Examples

Add this into your Filament `PannelProvider` class `panel()`
```php
use CWSPS154\UsersRolesPermissions\UsersRolesPermissionsPlugin;

$panel->databaseNotifications() //need to see the export files for the permission
    ->databaseTransactions() //optional
    ->plugins([UsersRolesPermissionsPlugin::make()]); //required to enable this extension
```

Register the plugin on the application's existing panel. The plugin discovers the package's Users Manager cluster on that panel; it does not create or register a separate panel, and it does not change the application's resource discovery namespace.

You can also update UserResource using `setUserResource(UserResource::class)` in the plugin
```php
use CWSPS154\UsersRolesPermissions\UsersRolesPermissionsPlugin;

$panel->plugins([UsersRolesPermissionsPlugin::make()->setUserResource(UserResource::class)]);
```
You can create custom `UserResource` and extend `CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\UserResource as CoreUserResource`

Add the `CWSPS154\UsersRolesPermissions\Models\HasRole` `trait` in `User` Model
```php
use HasRole;
```

And the `User` model should `implements` these `interfaces`'s `Spatie\MediaLibrary\HasMedia`, `Filament\Models\Contracts\HasAvatar` and `Filament\Models\Contracts\FilamentUser`

```php
implements HasMedia, HasAvatar, FilamentUser
```
Also don't forget add these in you User model
```php
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'password',
        'role_id',
        'last_seen',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen' => 'datetime',
            'is_active' => 'boolean',
        ];
    }
```
Run

```shell
# for laravel 11
php artisan make:queue-batches-table
php artisan make:notifications-table //ensure these queues and notifications migrates are published
# for laravel 10
php artisan queue:batches-table
php artisan notifications:table
# for both
php artisan vendor:publish --tag=filament-actions-migrations //publish filament import and export migrations
php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations" //publish spatie media provider
php artisan users-roles-permissions:install
php artisan filament:assets
```

By default, you will get the user which have `email` `admin@gmail.com` & `password` `admin@123`.

Note: For the user which is_admin user have all permission by default.

You can publish the config file `users-roles-permissions.php`, by running this command

```shell
php artisan vendor:publish --tag=users-roles-permissions-config
```
you can create additional permissions using `cwsps-permissions.php` config file.
The updated permissions can sync to database using this command
```shell
php artisan permissions:sync
```

Note:Override may do in random manner for packages, the project config have more priority

In your languages directory, add an extra translation for the mobile field by `propaganistas/laravel-phone`

Note:run this command to publish lang folder
```shell
php artisan lang:publish
```

```php
'phone' => 'The :attribute field must be a valid number.',
```

## Screenshots

![User Roles Permissions Screenshot](screenshorts/user-list.png)

![User Roles Permissions Screenshot](screenshorts/user-create.png)

![User Roles Permissions Screenshot](screenshorts/user-edit.png)

![User Roles Permissions Screenshot](screenshorts/edit-profile.png)

![User Roles Permissions Screenshot](screenshorts/role-list.png)

![User Roles Permissions Screenshot](screenshorts/role-create.png)

![User Roles Permissions Screenshot](screenshorts/role-edit.png)

![User Roles Permissions Screenshot](screenshorts/permission-list.png)
