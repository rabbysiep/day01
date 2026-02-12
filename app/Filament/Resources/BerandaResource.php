<?php

namespace App\Filament\Resources;

use App\Models\Beranda;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Tables\Columns as Tables;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions as Actions;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\BerandaResource\Pages;

class BerandaResource extends Resource
{
    protected static ?string $model = Beranda::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $modelLabel = 'Beranda';
    protected static ?string $pluralModelLabel = 'Halaman Beranda';

    protected static ?string $recordTitleAttribute = 'judul';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()->schema([

                    FileUpload::make('photo')
                        ->label('Foto Utama')
                        ->required()
                        ->image()
                        ->disk('public')
                        ->directory('beranda-photos')
                        ->columnSpanFull(),

                    TextInput::make('judul')
                        ->required()
                        ->maxLengtph(255)
                        ->columnSpanFull(),

                    RichEditor::make('deskripsi')
                        ->required()
                        // ->rows(5)
                        ->maxLength(65535)
                        ->columnSpanFull(),

                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\TextColumn::make('id')
                 ->searchable()
                ->sortable(),

                Tables\ImageColumn::make('photo')
                    ->square()
                    ->disk('public'),

                Tables\TextColumn::make('judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // Tambahkan filter jika perlu
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()->after(function (Beranda $record) {
                    try {
                        if ($record->photo && Storage::disk('public')->exists($record->photo)) {
                            Storage::disk('public')->delete($record->photo);
                        }
                    } catch (\Throwable $e) {
                        logger()->error('DeleteAction error: ' . $e->getMessage());
                    }
                }),
            ])
            ->bulkActions([
                Actions\DeleteBulkAction::make()->after(function (Collection $records) {
                    try {
                        foreach ($records as $record) {
                            if ($record->photo && Storage::disk('public')->exists($record->photo)) {
                                Storage::disk('public')->delete($record->photo);
                            }
                        }
                    } catch (\Throwable $e) {
                        logger()->error('BulkDelete error: ' . $e->getMessage());
                    }
                }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBerandas::route('/'),
            'create' => Pages\CreateBeranda::route('/create'),
            'edit' => Pages\EditBeranda::route('/{record}/edit'),
        ];
    }
}
