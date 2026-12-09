<?php

namespace CWSPS154\UsersRolesPermissions\Tests;

use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\PermissionResource;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\RoleResource;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\UserResource;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\UserResource\Pages\EditProfile;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Illuminate\Config\Repository;
use Illuminate\Container\Container;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class FilamentResourceSchemaTest extends TestCase
{
    private ?Container $previousContainer = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previousContainer = Container::getInstance();

        $container = new Container();
        $container->instance('config', new Repository([
            'users-roles-permissions' => [
                'cluster' => UserManager::class,
            ],
        ]));

        Container::setInstance($container);
    }

    protected function tearDown(): void
    {
        Container::setInstance($this->previousContainer);

        parent::tearDown();
    }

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

    public function test_package_cluster_does_not_leak_to_host_resources(): void
    {
        $this->assertSame(UserManager::class, UserResource::getCluster());
        $this->assertNull(HostResourceFixture::getCluster());
        $this->assertSame('Host Tools', HostResourceFixture::getNavigationGroup());
    }
}

final class HostResourceFixture extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Host Tools';
}
