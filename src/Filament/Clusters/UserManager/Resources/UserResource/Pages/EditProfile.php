<?php

/*
 * Copyright CWSPS154. All rights reserved.
 * @auth CWSPS154
 * @link  https://github.com/CWSPS154
 */

declare(strict_types=1);

namespace CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager\Resources\UserResource\Pages;

use App\Models\User;
use CWSPS154\UsersRolesPermissions\Filament\Clusters\UserManager;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Http;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Ysfkaya\FilamentPhoneInput\PhoneInputNumberType;

class EditProfile extends \Filament\Auth\Pages\EditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        $this->profileImageComponent(),
                        $this->getNameFormComponent(),
                        $this->getEmailFormComponent(),
                        $this->getMobileNumberComponent(),
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                        $this->getCurrentPasswordFormComponent(),
                    ]),
            ]);
    }

    /**
     * Mobile number
     */
    protected function getMobileNumberComponent(): PhoneInput
    {
        return PhoneInput::make('mobile')
            ->label(__('users-roles-permissions::users-roles-permissions.user.resource.form.mobile'))
            ->required()
            ->unique(User::class, 'mobile', ignoreRecord: true)
            ->rules(['phone'])
            ->ipLookup(function () {
                return rescue(fn () => Http::get('https://ipinfo.io/json')->json('country'), app()->getLocale(), report: false);
            })
            ->displayNumberFormat(PhoneInputNumberType::NATIONAL);
    }

    /**
     * Profile image
     */
    protected function profileImageComponent(): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make('media')
            ->collection('profile-images')
            ->conversion('avatar')
            ->image()
            ->maxSize(2048)
            ->label(__('users-roles-permissions::users-roles-permissions.user.resource.form.profile-image'));
    }

    public static function canAccess(): bool
    {
        return UserManager::checkAccess('getCanAccessEditProfile');
    }
}
