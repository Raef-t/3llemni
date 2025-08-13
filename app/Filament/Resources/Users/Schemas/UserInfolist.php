<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\ImageEntry;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('surname'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('email_verified_at')
                    ->dateTime(),
                TextEntry::make('verified_at')
                    ->dateTime(),
                TextEntry::make('last_login_at')
                    ->dateTime(),
                TextEntry::make('age')
                    ->numeric(),
                ImageEntry::make('avatar')
                    ->disk('public')
                    ->label('avatar')
                    ->extraImgAttributes([
                        'style' => 'width: 150px; height: 200px; object-fit: cover;', // تمطيط أو قص
                    ]),

                ImageEntry::make('identity_file')
                    ->disk('public')
                    ->label(' identity_file')   
                    ->openUrlInNewTab() 
                    ->extraImgAttributes([
                        'style' => 'width: 200px; height: 150px; object-fit: cover;', // تمطيط أو قص
                    ]),


                // TextEntry::make('identity_file_url')
                //     ->label('رابط الصورة')
                //     ->default(fn($record) => url('storage/' . ltrim($record->identity_file, '/'))),

                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('referred_by')
                    ->numeric(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
