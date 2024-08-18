<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CatergoryResource\Pages;
use App\Filament\Resources\CatergoryResource\RelationManagers;
use App\Models\Catergory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class CatergoryResource extends Resource
{
    protected static ?string $model = Catergory::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make([
                    Grid::make(2)
                        ->schema([
                            TextInput::make('name')->required()->maxLength(255)->live(onBlur:true)->afterStateUpdated(fn(string $operation, $state,Set $set)=>$operation==='create'?$set('slug',Str::slug($state)):null),
                            TextInput::make('slug')->required()->disabled()->maxLength(255)->dehydrated()->unique(Catergory::class, 'slug',ignoreRecord:true),
                        
                        ]),
                    FileUpload::make('image')->Image()->directory('catergories'),
                    Toggle::make('is_active')->required()->default(true)
                ])
                // Forms\Components\TextInput::make('name')
                //     ->required()
                //     ->maxLength(255),
                // Forms\Components\TextInput::make('slug')
                //     ->required()
                //     ->maxLength(255),
                // Forms\Components\FileUpload::make('image')
                //     ->image(),
                // Forms\Components\Toggle::make('is_active')
                //     ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
                ])
                
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCatergories::route('/'),
            'create' => Pages\CreateCatergory::route('/create'),
            'edit' => Pages\EditCatergory::route('/{record}/edit'),
        ];
    }
}
