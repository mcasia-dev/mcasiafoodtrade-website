<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class SectionHeading extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('eyebrow')
                ->label('Eyebrow Text')
                ->maxLength(60),
            TextInput::make('title')
                ->required()
                ->maxLength(120),
            Textarea::make('subtitle')
                ->rows(3)
                ->maxLength(300),
            Select::make('alignment')
                ->options([
                    'left' => 'Left',
                    'center' => 'Center',
                    'right' => 'Right',
                ])
                ->default('left')
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.section-heading';
    }
}
