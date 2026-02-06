<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class Hero extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('headline')
                ->required()
                ->maxLength(120),
            Textarea::make('subheadline')
                ->rows(3)
                ->maxLength(300),
            TextInput::make('button_label')
                ->label('Button Label')
                ->maxLength(40),
            TextInput::make('button_url')
                ->label('Button URL')
                ->url()
                ->maxLength(255),
            FileUpload::make('background_image')
                ->image()
                ->directory('page-builder/hero'),
            Toggle::make('centered')
                ->default(true),
            Select::make('text_size')
                ->label('Text Size')
                ->options([
                    'sm' => 'Small',
                    'md' => 'Medium',
                    'lg' => 'Large',
                ])
                ->default('md')
                ->required(),
            TextInput::make('text_color')
                ->label('Text Color (hex)')
                ->placeholder('Example: #ffffff')
                ->maxLength(7),
            Select::make('subheadline_size')
                ->label('Subheadline Size')
                ->options([
                    'sm' => 'Small',
                    'md' => 'Medium',
                    'lg' => 'Large',
                ])
                ->default('sm')
                ->required(),
            TextInput::make('subheadline_color')
                ->label('Subheadline Color (hex)')
                ->placeholder('Example: #ffffff')
                ->maxLength(7),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.hero';
    }

    public static function formatForSingleView(array $data): array
    {
        $data['background_image_url'] = static::getUrlForFile(data_get($data, 'background_image'));

        return $data;
    }
}
