<?php

namespace App\Filament\Resources\MembershipApplications\Schemas;

use App\Models\MembershipApplication;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MembershipApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Podnosilac')
                    ->columns(3)
                    ->columnSpanFull()
                    ->components([
                        TextEntry::make('full_name')->label('Ime i prezime'),
                        TextEntry::make('age')->label('Godine'),
                        TextEntry::make('city')->label('Grad / opština')->placeholder('Nije navedeno'),
                        TextEntry::make('email')->label('Imejl')->url(fn (MembershipApplication $r) => 'mailto:' . $r->email),
                        TextEntry::make('phone')->label('Telefon')->placeholder('—')
                            ->url(fn (MembershipApplication $r) => $r->phone ? 'tel:' . preg_replace('/[^+\d]/', '', $r->phone) : null),
                        TextEntry::make('locale')->label('Jezik prijave')->formatStateUsing(fn (string $state) => $state === 'en' ? 'Engleski' : 'Srpski'),
                        IconEntry::make('parental_consent')->label('Saglasnost roditelja')->boolean()
                            ->visible(fn (MembershipApplication $r) => $r->isMinor()),
                    ]),
                Section::make('Interesovanja i poruka')
                    ->columnSpanFull()
                    ->components([
                        TextEntry::make('interests')->label('Čime bi voleo da se bavi')->state(fn (MembershipApplication $r) => $r->interestLabels() ?: null)->placeholder('Nije izabrano'),
                        TextEntry::make('message')->label('Poruka')->placeholder('Bez poruke.'),
                    ]),
                Section::make('Obrada')
                    ->columns(3)
                    ->columnSpanFull()
                    ->components([
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state) => MembershipApplication::STATUSES[$state] ?? $state)
                            ->color(fn (string $state) => match ($state) {
                                'new' => 'warning',
                                'contacted' => 'info',
                                'joined' => 'success',
                                default => 'gray',
                            }),
                        TextEntry::make('created_at')->label('Primljeno')->dateTime('d.m.Y H:i'),
                        TextEntry::make('read_at')->label('Pročitano')->dateTime('d.m.Y H:i')->placeholder('—'),
                        TextEntry::make('admin_note')->label('Interna beleška')->placeholder('—')->columnSpanFull(),
                    ]),
            ]);
    }
}
