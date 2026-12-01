<?php

namespace Michaeld555\FilamentCroppie\Tests\Fixtures;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;
use Michaeld555\FilamentCroppie\Components\Croppie;

class UploadForm extends Component implements HasForms
{
    use InteractsWithForms;

    public array $data = [];

    public ?string $saved = null;

    public function mount(?string $avatar = null): void
    {
        $this->form->fill(['avatar' => $avatar]);
    }

    protected function getFormSchema(): array
    {
        return [Croppie::make('avatar')->disk('public')->directory('avatars')->preserveFilenames()->required()];
    }

    protected function getFormStatePath(): string
    {
        return 'data';
    }

    public function save(): void
    {
        $this->saved = $this->form->getState()['avatar'];
    }

    public function render(): string
    {
        return '<form wire:submit="save">{{ $this->form }}<button type="submit">Save</button>{{ $saved }}</form>';
    }
}
