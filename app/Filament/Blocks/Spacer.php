<?php
namespace App\Filament\Blocks;

use Filament\Forms\Components\Select;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class Spacer extends BaseBlock
{
    public static function getBlockSchema(): array
    {
        return [
            Select::make('size')
                ->options([
                    'xs' => 'Extra Small',
                    'sm' => 'Small',
                    'md' => 'Medium',
                    'lg' => 'Large',
                    'xl' => 'Extra Large',
                ])
                ->default('md')
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.spacer';
    }
}
