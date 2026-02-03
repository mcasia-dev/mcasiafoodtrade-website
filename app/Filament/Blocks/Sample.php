<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class Sample extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            FileUpload::make('image'),
            RichEditor::make('text')
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.sample';
    }
}
