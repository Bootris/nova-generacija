<?php

namespace App\Filament\Resources\MembershipApplications\Pages;

use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Models\MembershipApplication;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewMembershipApplication extends ViewRecord
{
    protected static string $resource = MembershipApplicationResource::class;

    protected static ?string $title = 'Prijava';

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if (! $this->record->read_at) {
            $this->record->update(['read_at' => now()]);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('process')
                ->label('Obradi prijavu')
                ->icon(Heroicon::OutlinedPencilSquare)
                ->schema([
                    Select::make('status')
                        ->label('Status')
                        ->options(MembershipApplication::STATUSES)
                        ->default(fn () => $this->record->status)
                        ->required()
                        ->native(false),
                    Textarea::make('admin_note')
                        ->label('Interna beleška')
                        ->default(fn () => $this->record->admin_note)
                        ->rows(3),
                ])
                ->action(function (array $data): void {
                    $this->record->update($data);
                    Notification::make()->title('Prijava ažurirana')->success()->send();
                }),
            Action::make('reply')
                ->label('Odgovori imejlom')
                ->icon(Heroicon::OutlinedEnvelope)
                ->color('gray')
                ->url(fn (): string => 'mailto:' . $this->record->email . '?subject=' . rawurlencode('Nova Generacija: tvoja prijava'))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
