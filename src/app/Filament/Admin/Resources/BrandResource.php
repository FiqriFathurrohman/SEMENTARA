<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources;

use App\Models\Brand;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Schemas\Schema; // Sesuai versi terbaru yang kamu gunakan
use Illuminate\Database\Eloquent\Model;

final class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    // Type Hinting sesuai spek Laravel 12 / PHP 8.4
    protected static string|null|\BackedEnum $navigationIcon = 'heroicon-o-tag';
    protected static string|null|\UnitEnum $navigationGroup = 'Master Data';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Section::make('BRAND MANAGEMENT')
                ->description('Input merk unit elektronik yang akan dikelola CRM.')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('NAMA BRAND')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->placeholder('Contoh: SAMSUNG')
                        ->extraInputAttributes(['style' => 'text-transform: uppercase']),

                    Forms\Components\Toggle::make('is_active')
                        ->label('STATUS AKTIF')
                        ->default(true)
                        ->onColor('success')
                        ->offColor('danger'),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('NAMA BRAND')
                    ->searchable()
                    ->sortable()
                    ->weight('black')
                    ->color('primary'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('STATUS')
                    ->boolean()
                    ->trueIcon('heroicon-s-check-circle')
                    ->falseIcon('heroicon-s-x-circle'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('TERDAFTAR')
                    ->dateTime('d M Y')
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Filter Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Admin\Resources\BrandResource\Pages\ListBrands::route('/'),
        ];
    }
}