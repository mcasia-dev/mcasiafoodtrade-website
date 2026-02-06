<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class CallToAction extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')
                ->required()
                ->maxLength(120),
            Textarea::make('text')
                ->rows(4)
                ->required(),
            TextInput::make('button_label')
                ->label('Button Label')
                ->required()
                ->maxLength(40),
            TextInput::make('button_url')
                ->label('Button URL')
                ->url()
                ->required()
                ->maxLength(255),
            Toggle::make('full_width')
                ->label('Full Width')
                ->default(true),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.call-to-action';
    }
}
