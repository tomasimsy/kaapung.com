<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Resources\PostResource\RelationManagers;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckBox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Hidden;
use illuminate\Support\Facades\Auth;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        // $user = Auth::user(); // Get the authenticated user
        // $userId = $user->id; // Assuming 'id' is the user ID field in your user model
        // $teamId = $user->currentTeam->id;

        $user = Auth::user(); // Get the authenticated user
        $userId = $user->id; // Assuming 'id' is the user ID field in your user model
        $teamId = $user->currentTeam->id;

        return $form
            ->schema([
                Section::make('Main Content')->schema(
                    [
                        TextInput::make('title'),
                        TextInput::make('slug'),
                        TextInput::make('team_id')->default($teamId),
                        TextInput::make('user_id')->default($userId),


                    ]
                )->columns(4),
                 Section::make('Meta')->schema(
                     [
                        DateTimePicker::make('published_at'),
                        CheckBox::make('featured'),
                        Select::make('categories')
                            ->relationship('categories','title')
                            ->searchable(),
                     ]
                 )->columns(4)
            ]);
    }

    public static function table(Table $table): Table
    {
        $user = Auth::user();
        $userName = Auth::user()->name; // Get the authenticated user
        $userId = $user->id; // Assuming 'id' is the user ID field in your user model

        return $table //I want to access this data by user ID
            ->modifyQueryUsing(function (Builder $query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('team_id'),
                TextColumn::make('slug'),
                TextColumn::make('published_at'),
                // TextColumn::make($userName),

            ])

            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ])->defaultSort('created_at', 'desc');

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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
