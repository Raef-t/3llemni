<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\{DateTimePicker, TextInput, FileUpload, Select};
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('roles')
                    ->multiple()
                    ->relationship('roles', 'name')
                    ->preload()
                    ->label('Roles'),

                TextInput::make('surname')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required(),

                TextInput::make('phone')
                    ->tel()
                    ->required(),

                TextInput::make('age')
                    ->numeric()
                    ->required(),

                FileUpload::make('avatar')
                    ->label('avatar')
                    ->image()
                    ->imagePreviewHeight('200')
                    ->imageEditor()
                    ->disk('public')
                    ->directory('avatars')
                    ->visibility('public')
                    ->downloadable() // زر تحميل
                    ->openable() // زر فتح
                    ->preserveFilenames()
                    ->hint(' : jpg, png')
                    ->maxSize(2048),

                FileUpload::make('identity_file')
                    ->label('identity_file')
                    ->image()
                    ->imagePreviewHeight('200') // يعرض المعاينة
                    ->imageEditor() // محرر صور داخل الفورم
                    ->directory('identities')
                    ->disk('public')
                    ->visibility('public')
                    ->downloadable() // زر تحميل
                    ->openable() // زر فتح
                    ->preserveFilenames()
                    ->hint(' : jpg, png')
                    ->maxSize(2048),

                TextInput::make('password')
                    ->password()
                    ->required(fn(string $context): bool => $context === 'create')
                    ->dehydrated(fn($state) => filled($state))
                    ->dehydrateStateUsing(fn($state) => bcrypt($state)),

                DateTimePicker::make('verified_at'),

                DateTimePicker::make('last_login_at')
                    ->disabled(),

                Select::make('referred_by')
                    ->label('Referred By')
                    ->relationship('referrer', 'name')
                    ->nullable()
                    ->searchable()
                    ->preload()
                    ->dehydrated(fn($state) => filled($state)) // أو fn ($state) => $state !== ''
                    ->default(null)
                    ->afterStateHydrated(function (Select $component, $state) {
                        // تأكد من تحويل '' إلى null عند تحميل النموذج
                        if ($state === '') {
                            $component->state(null);
                        }
                    }),

            ]);
    }
}
