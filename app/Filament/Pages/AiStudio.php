<?php

namespace App\Filament\Pages;

use App\Services\AiService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AiStudio extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static string $view = 'filament.pages.ai-studio';

    protected static ?string $navigationGroup = 'AI';

    protected static ?string $title = 'AI Studio';

    protected static ?string $navigationLabel = 'AI Generators';

    public ?array $data = [];

    public ?string $output = null;

    public function mount(): void
    {
        $this->form->fill([
            'type' => 'blog',
            'prompt' => 'What Seattle buyers should know before a rainy-season home inspection',
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('type')
                    ->options([
                        'blog' => 'Blog / knowledge draft',
                        'description' => 'Service description',
                        'automation' => 'Automation ideas',
                        'troubleshoot' => 'Troubleshooting',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('prompt')
                    ->rows(5)
                    ->required(),
            ])
            ->statePath('data');
    }

    public function generate(AiService $ai): void
    {
        $state = $this->form->getState();
        $this->output = $ai->generate($state['type'], $state['prompt']);
        Notification::make()->title('AI draft ready')->success()->send();
    }
}
