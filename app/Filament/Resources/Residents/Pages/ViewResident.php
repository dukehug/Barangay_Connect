<?php

namespace App\Filament\Resources\Residents\Pages;

use App\Filament\Resources\Residents\ResidentResource;
use App\Models\Resident;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ViewResident extends ViewRecord
{
    protected static string $resource = ResidentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('changePassword')
                ->label('Change Password')
                ->icon('lucide-pencil')
                ->authorize('changePassword')
                ->modalHeading('Change Resident Password')
                ->modalDescription('Set a new password for this resident account. The resident can use it the next time they log in.')
                ->modalSubmitActionLabel('Save Password')
                ->schema([
                    TextInput::make('password')
                        ->label('New Password')
                        ->password()
                        ->autocomplete('new-password')
                        ->required()
                        ->minLength(8)
                        ->confirmed(),
                    TextInput::make('password_confirmation')
                        ->label('Confirm new Password')
                        ->password()
                        ->autocomplete('new-password')
                        ->required()
                        ->dehydrated(false),
                ])
                ->action(function (array $data, Resident $record): void {
                    Gate::forUser(Filament::auth()->user())->authorize('changePassword', $record);

                    $record->password = $data['password'];
                    $record->setRememberToken(Str::random(60));
                    $record->save();

                    Notification::make()->success()->title('Resident password updated')->send();
                }),
        ];
    }
}
