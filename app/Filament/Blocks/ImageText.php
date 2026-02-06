<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class ImageText extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            FileUpload::make('image')
                ->image()
                ->required()
                ->directory('page-builder/image-text'),
            TextInput::make('title')
                ->required()
                ->maxLength(120),
            Textarea::make('text')
                ->rows(5)
                ->required(),
            Select::make('image_position')
                ->options([
                    'left' => 'Image Left',
                    'right' => 'Image Right',
                ])
                ->default('left')
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.image-text';
    }

    public static function formatForSingleView(array $data): array
    {
        $data['image_url'] = static::getUrlForFile(data_get($data, 'image'));

        return $data;
    }
}
