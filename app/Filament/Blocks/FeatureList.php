<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class FeatureList extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')
                ->required()
                ->maxLength(120),
            Textarea::make('intro')
                ->rows(3)
                ->maxLength(300),
            Repeater::make('features')
                ->schema([
                    TextInput::make('feature_title')
                        ->required()
                        ->maxLength(80),
                    Textarea::make('feature_text')
                        ->rows(3)
                        ->required(),
                ])
                ->minItems(2)
                ->defaultItems(3)
                ->collapsible(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.feature-list';
    }
}
