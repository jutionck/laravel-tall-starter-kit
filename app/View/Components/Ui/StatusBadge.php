<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class StatusBadge extends Component
{
    public bool $active;
    public string $size;
    public string $variant;
    public bool $showText;
    public string $activeText;
    public string $inactiveText;

    public string $sizeClass;
    public string $variantClass;
    public string $badgeBgClass;

    public function __construct(
        bool $active = false,
        string $size = 'sm',
        string $variant = 'default',
        bool $showText = true,
        string $activeText = 'Active',
        string $inactiveText = 'Inactive',
    ) {
        $this->active = $active;
        $this->size = $size;
        $this->variant = $variant;
        $this->showText = $showText;
        $this->activeText = $activeText;
        $this->inactiveText = $inactiveText;

        $this->sizeClass = $this->getSizeConfig($size);
        $this->variantClass = $this->getVariantConfig($variant);

        $this->badgeBgClass = $active
            ? 'bg-green-50/90 text-green-700 border border-green-200 shadow-sm'
            : 'bg-gray-50/90 text-gray-600 border border-gray-200';
    }

    private function getSizeConfig(string $size): string
    {
        return match($size) {
            'xs' => 'px-2 py-0.5 text-[10px]',
            'sm' => 'px-2.5 py-1 text-[11px]',
            'md' => 'px-3 py-1.5 text-xs',
            'lg' => 'px-4 py-2 text-sm',
            default => throw new \InvalidArgumentException("Invalid size: {$size}. Allowed values: xs, sm, md, lg"),
        };
    }

    private function getVariantConfig(string $variant): string
    {
        return match($variant) {
            'dot' => 'rounded-full',
            'pill' => 'rounded-full',
            'square' => 'rounded',
            'default' => 'rounded-md',
            default => throw new \InvalidArgumentException("Invalid variant: {$variant}. Allowed values: dot, pill, square, default"),
        };
    }

    public function render()
    {
        return view('components.ui.status-badge');
    }
}
