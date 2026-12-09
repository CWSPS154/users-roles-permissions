<?php

namespace CWSPS154\UsersRolesPermissions\Tests;

use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\PermissionResource;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\RoleResource;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\UserResource;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\UserResource\Pages\EditProfile;
use Filament\Schemas\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class FilamentResourceSchemaTest extends TestCase
{
    #[DataProvider('resourceMethods')]
    public function test_resource_schema_methods_match_filament_four_contract(string $resource, string $methodName): void
    {
        $method = new ReflectionMethod($resource, $methodName);

        $this->assertSame(Schema::class, $method->getParameters()[0]->getType()->getName());
        $this->assertSame(Schema::class, $method->getReturnType()->getName());
    }

    public static function resourceMethods(): array
    {
        return [
            'permission infolist' => [PermissionResource::class, 'infolist'],
            'role form' => [RoleResource::class, 'form'],
            'user form' => [UserResource::class, 'form'],
            'profile form' => [EditProfile::class, 'form'],
        ];
    }
}
