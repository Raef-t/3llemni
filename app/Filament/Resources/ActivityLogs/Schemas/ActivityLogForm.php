<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Auth;

class ActivityLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('المستخدم')
                    ->relationship('user', 'name')  // يفترض أن User لديه حقل 'name'
                    ->default(Auth::id())
                    ->required()    
                    ->placeholder(' ')
                  ,
                TextInput::make('action')
                    ->required(),
            ]);
    }
}
