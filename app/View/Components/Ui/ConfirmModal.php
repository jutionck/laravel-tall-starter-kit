<?php

namespace App\View\Components\Ui;

use Illuminate\View\Component;

class ConfirmModal extends Component
{
    public string $id;
    public string $title;
    public string $message;
    public string $confirmText;
    public string $cancelText;
    public string $confirmButtonType;
    public string $action;

    public function __construct(
        string $id = 'confirmModal',
        string $title = 'Konfirmasi',
        string $message = 'Apakah Anda yakin?',
        string $confirmText = 'Ya, Lanjutkan',
        string $cancelText = 'Batal',
        string $confirmButtonType = 'danger',
        string $action = '',
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->message = $message;
        $this->confirmText = $confirmText;
        $this->cancelText = $cancelText;
        $this->confirmButtonType = $confirmButtonType;
        $this->action = $action;

        $buttonConfig = $this->getButtonConfig($confirmButtonType);
        $this->confirmButtonClass = $buttonConfig['class'];
        $this->confirmButtonIcon = $buttonConfig['icon'];
    }

    private function getButtonConfig(string $type): array
    {
        return match ($type) {
            'danger' => [
                'class' => 'bg-red-600 hover:bg-red-700 text-white border-red-700 focus:ring-red-500',
                'icon' => '<svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>',
            ],
            'warning' => [
                'class' => 'bg-amber-500 hover:bg-amber-600 text-white border-amber-600 focus:ring-amber-500',
                'icon' => '<svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
            ],
            'primary' => [
                'class' => 'bg-primary-600 hover:bg-primary-700 text-white border-primary-700 focus:ring-primary-500',
                'icon' => '<svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>',
            ],
            'success' => [
                'class' => 'bg-green-600 hover:bg-green-700 text-white border-green-700 focus:ring-green-500',
                'icon' => '<svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
            ],
            default => throw new \InvalidArgumentException("Invalid button type: {$type}. Allowed values: danger, warning, primary, success"),
        };
    }

    public function render()
    {
        return view('components.ui.confirm-modal');
    }
}
