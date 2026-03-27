<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class DataCard extends Component
{
    public string $title;
    public ?string $description;
    public ?string $maxWidth;
    public ?string $icon;
    public bool $bordered;
    public bool $collapsible;
    public ?string $footer;

    public string $headerClass;
    public string $borderClass;
    public string $titleClass;
    public string $iconBgClass;
    public string $iconTextClass;

    public function __construct(
        string $title,
        ?string $description = null,
        ?string $maxWidth = null,
        ?string $icon = null,
        string $color = 'primary',
        bool $bordered = false,
        bool $collapsible = false,
        ?string $footer = null,
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->maxWidth = $maxWidth;
        $this->icon = $icon;
        $this->bordered = $bordered;
        $this->collapsible = $collapsible;
        $this->footer = $footer;

        $colorConfig = $this->getColorConfig($color);
        $this->headerClass = $colorConfig['header-bg'];
        $this->borderClass = $colorConfig['border'];
        $this->titleClass = $colorConfig['text'];
        $this->iconBgClass = $colorConfig['icon-bg'];
        $this->iconTextClass = $colorConfig['icon-text'];
    }

    private function getColorConfig(string $color): array
    {
        return match($color) {
            'primary' => [
                'header-bg' => 'bg-gradient-to-r from-primary-50 via-white to-primary-50/70',
                'border' => 'border-primary-200/80',
                'text' => 'text-primary-900',
                'icon-bg' => 'bg-primary-100 ring-1 ring-primary-200/70',
                'icon-text' => 'text-primary-700',
            ],
            'success' => [
                'header-bg' => 'bg-gradient-to-r from-green-50 via-white to-green-50/70',
                'border' => 'border-green-200/80',
                'text' => 'text-green-900',
                'icon-bg' => 'bg-green-100 ring-1 ring-green-200/70',
                'icon-text' => 'text-green-700',
            ],
            'warning' => [
                'header-bg' => 'bg-gradient-to-r from-amber-50 via-white to-amber-50/70',
                'border' => 'border-amber-200/80',
                'text' => 'text-amber-900',
                'icon-bg' => 'bg-amber-100 ring-1 ring-amber-200/70',
                'icon-text' => 'text-amber-700',
            ],
            'danger' => [
                'header-bg' => 'bg-gradient-to-r from-red-50 via-white to-red-50/70',
                'border' => 'border-red-200/80',
                'text' => 'text-red-900',
                'icon-bg' => 'bg-red-100 ring-1 ring-red-200/70',
                'icon-text' => 'text-red-700',
            ],
            'info' => [
                'header-bg' => 'bg-gradient-to-r from-purple-50 via-white to-purple-50/70',
                'border' => 'border-purple-200/80',
                'text' => 'text-purple-900',
                'icon-bg' => 'bg-purple-100 ring-1 ring-purple-200/70',
                'icon-text' => 'text-purple-700',
            ],
            default => throw new \InvalidArgumentException("Invalid color: {$color}. Allowed values: primary, success, warning, danger, info"),
        };
    }

    public function render()
    {
        return view('components.ui.data-card');
    }
}
