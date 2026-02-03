<?php
namespace App\Filament\Resources;

use App\Models\Page;
use Filament\Tables;
use Filament\Forms\Set;
use Filament\Forms\Form;
use App\Enums\PageStatus;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Filament\Blocks\Hero;
use App\Filament\Blocks\Sample;
use App\Filament\Blocks\Spacer;
use Filament\Resources\Resource;
use App\Filament\Blocks\ImageText;
use App\Filament\Blocks\FeatureList;
use App\Filament\Blocks\CallToAction;
use Filament\Forms\Components\Select;
use App\Filament\Blocks\SectionHeading;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use App\Filament\Resources\PageResource\Pages;
use Redberry\PageBuilderPlugin\Components\Forms\PageBuilder;
use Redberry\PageBuilderPlugin\Components\Forms\PageBuilderPreview;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                TextInput::make('slug'),

                Select::make('status')
                    ->options(PageStatus::filamentOptions())
                    ->required()
                    ->columnSpanFull(),

                PageBuilder::make('website_content')
                    ->blocks([
                        Hero::class,
                        SectionHeading::class,
                        ImageText::class,
                        FeatureList::class,
                        CallToAction::class,
                        Spacer::class,
                        Sample::class,
                    ])
                    ->reorderable(),

                PageBuilderPreview::make('website_content_preview')
                    ->pageBuilderField('website_content')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('slug')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('status')
                    ->sortable()
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        PageStatus::DRAFT->value     => 'warning',
                        PageStatus::PUBLISHED->value => 'success',
                    }),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
