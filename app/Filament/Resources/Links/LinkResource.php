<?php

namespace App\Filament\Resources\Links;

use App\Filament\Resources\Links\Pages\ManageLinks;
use App\Filament\Resources\Links\Pages\ViewLink;
use App\Filament\Resources\Links\RelationManagers\ClickLogsRelationManager;
use App\Models\Link;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?string $recordTitleAttribute = 'short_code';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('original_url')
                    ->label('Original URL')
                    ->required()
                    ->url()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('short_code')
            ->modifyQueryUsing(fn (Builder $query) => $query->where('user_id', auth()->id()))
            ->columns([
                TextColumn::make('short_code')
                    ->label('Short Code')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Copied!'),
                TextColumn::make('short_url')
                    ->label('Short URL')
                    ->state(fn (Link $record): string => url($record->short_code))
                    ->copyable()
                    ->copyMessage('Copied!'),
                TextColumn::make('original_url')
                    ->label('Original URL')
                    ->limit(50)
                    ->searchable()
                    ->copyable(),
                TextColumn::make('click_logs_count')
                    ->label('Clicks')
                    ->counts('clickLogs')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->label('View'),
                EditAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['user_id'] = auth()->id();

                        return $data;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ClickLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLinks::route('/'),
            'view' => ViewLink::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Link::query()->where('user_id', auth()->id())->count();
    }
}
