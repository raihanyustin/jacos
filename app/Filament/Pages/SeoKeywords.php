<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Keyword global yang dipasang di meta keywords semua halaman website
 * (homepage, program, admission, news, semua artikel, dll).
 */
class SeoKeywords extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?string $navigationLabel = 'SEO Keywords';
    protected static ?string $title = 'SEO Keywords';
    protected static ?int $navigationSort = 6;

    protected static string $view = 'filament.pages.seo-keywords';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user && !$user->isAdmissionOfficer();
    }

    public function mount(): void
    {
        $this->form->fill(['keywords' => SiteSetting::seoKeywords()]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Keyword untuk semua halaman')
                    ->description('Keyword ini otomatis dipasang di semua halaman website dan semua artikel. Tidak tampil ke pengunjung (tersimpan di kode halaman).')
                    ->schema([
                        TagsInput::make('keywords')
                            ->label('Keywords')
                            ->placeholder('Ketik keyword, lalu tekan Enter')
                            ->helperText('Tambah: ketik lalu tekan Enter. Hapus: klik tanda × di keyword. Jangan lupa klik Simpan.')
                            ->reorderable()
                            ->splitKeys(['Enter', ',']),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $keywords = collect($this->form->getState()['keywords'] ?? [])
            ->map(fn ($k) => trim((string) $k))
            ->filter()
            ->unique(fn ($k) => mb_strtolower($k))
            ->values()
            ->all();

        SiteSetting::set('seo_keywords', $keywords);
        $this->form->fill(['keywords' => $keywords]);

        Notification::make()
            ->title('Keyword tersimpan')
            ->body('Sudah aktif di semua halaman website.')
            ->success()
            ->send();
    }
}
