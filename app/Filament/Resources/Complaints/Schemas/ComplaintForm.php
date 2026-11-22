<?php

namespace App\Filament\Resources\Complaints\Schemas;

use App\Enums\ComplaintStatus;
use App\Filament\Resources\Complaints\Pages\EditComplaint;
use App\Models\Resident;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['default' => 1, 'xl' => 3])->components([

            Group::make([
                Section::make('Complaint Details')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->schema([
                        Select::make('resident_id')
                            ->label('Resident')
                            ->relationship('resident', 'first_name')
                            ->getOptionLabelFromRecordUsing(fn (Resident $record): string => $record->full_name)
                            ->disabled()
                            ->required(),
                        TextInput::make('complaint_type')
                            ->label('Category')
                            ->disabled()
                            ->required(),
                        Textarea::make('content')
                            ->label('What happened')
                            ->disabled()
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                        View::make('filament.complaint-location')
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),

                Section::make('Office Record & History')->icon('heroicon-o-clock')->collapsible()
                    ->schema([View::make('filament.complaint-summary')])->columnSpanFull(),
                Section::make('Attachments')->icon('heroicon-o-photo')->collapsible()
                    ->schema([
                        View::make('filament.complaint-attachments'),
                    ])->columnSpanFull(),
            ])->columnSpan(['default' => 1, 'xl' => 2]),

            Group::make([
                Section::make('Review & Next step')->icon('heroicon-o-clipboard-document-check')
                    ->schema([
                        Select::make('status')
                            ->label('Next step')
                            ->options(ComplaintStatus::class)
                            ->default('pending')
                            ->required(),
                        Textarea::make('review_note')->label('Message to resident')->maxLength(5000)->rows(3)
                            ->helperText('Explain the status or next steps. The resident can see this message in their complaint details.'),
                    ]),
                Group::make(fn (EditComplaint $livewire): array => [$livewire->getFormActionsContentComponent()]),
            ])->columnSpan(1),
        ]);
    }
}
