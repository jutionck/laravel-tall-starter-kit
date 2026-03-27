<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class Table extends Component
{
    public string $size;
    public bool $bordered;
    public bool $striped;
    public bool $hoverable;

    public string $theadClass;
    public string $theadSizeClass;
    public string $theadTextClass;
    public string $tbodySizeClass;
    public string $tbodyHoverClass;

    public mixed $paginator;

    public function __construct(
        string $color = 'primary',
        string $size = 'normal',
        bool $bordered = false,
        bool $striped = true,
        bool $hoverable = true,
        $paginator = null
    ) {
        $this->size = $size;
        $this->bordered = $bordered;
        $this->striped = $striped;
        $this->hoverable = $hoverable;
        $this->paginator = $paginator;

        $colorConfig = $this->getColorConfig($color);
        $this->theadClass = $colorConfig['thead'];
        $this->theadTextClass = $colorConfig['text'];
        $this->tbodyHoverClass = $colorConfig['bg-hover'];

        $sizeConfig = $this->getSizeConfig($size);
        $this->theadSizeClass = $sizeConfig['thead'];
        $this->tbodySizeClass = $sizeConfig['tbody'];
    }

    private function getColorConfig(string $color): array
    {
        $neutral = [
            'thead' => 'bg-gray-100 border-gray-200',
            'text' => 'text-gray-700',
            'bg-hover' => '[&>tr:hover]:bg-gray-50',
        ];

        return match($color) {
            'primary' => $neutral,
            'success' => $neutral,
            'warning' => $neutral,
            'danger' => $neutral,
            'info' => $neutral,
            'gray' => $neutral,
            default => throw new \InvalidArgumentException("Invalid color: {$color}. Allowed values: primary, success, warning, danger, info, gray"),
        };
    }

    private function getSizeConfig(string $size): array
    {
        return match($size) {
            'normal' => [
                'thead' => '[&>th]:px-6 [&>th]:py-3.5 [&>th]:text-[11px]',
                'tbody' => '[&>tr>td]:px-6 [&>tr>td]:py-3.5 [&>tr>td]:text-sm',
            ],
            'compact' => [
                'thead' => '[&>th]:px-4 [&>th]:py-2.5 [&>th]:text-[11px]',
                'tbody' => '[&>tr>td]:px-4 [&>tr>td]:py-3 [&>tr>td]:text-sm',
            ],
            'spacious' => [
                'thead' => '[&>th]:px-8 [&>th]:py-5 [&>th]:text-xs',
                'tbody' => '[&>tr>td]:px-8 [&>tr>td]:py-6 [&>tr>td]:text-base',
            ],
            default => throw new \InvalidArgumentException("Invalid size: {$size}. Allowed values: normal, compact, spacious"),
        };
    }

    public function render()
    {
        return view('components.ui.table');
    }
}
