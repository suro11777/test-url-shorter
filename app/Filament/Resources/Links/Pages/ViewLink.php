<?php

namespace App\Filament\Resources\Links\Pages;

use App\Filament\Resources\Links\LinkResource;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class ViewLink extends ViewRecord
{
    protected static string $resource = LinkResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('short_code')
                    ->label('Short Code')
                    ->copyable()
                    ->copyMessage('Copied!'),
                TextEntry::make('short_url')
                    ->label('Short URL')
                    ->state(fn ($record): string => url($record->short_code))
                    ->copyable()
                    ->copyMessage('Copied!'),
                TextEntry::make('original_url')
                    ->label('Original URL')
                    ->limit(50)
                    ->tooltip(fn ($record): string => $record->original_url)
                    ->copyable()
                    ->copyMessage('Copied!')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label('Created')
                    ->dateTime(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
