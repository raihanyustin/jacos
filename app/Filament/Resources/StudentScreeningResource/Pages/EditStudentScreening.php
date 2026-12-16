<?php

namespace App\Filament\Resources\StudentScreeningResource\Pages;

use App\Filament\Resources\StudentScreeningResource;
use App\Mail\ScreeningConfirmationMail;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EditStudentScreening extends EditRecord
{
    protected static string $resource = StudentScreeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('resend_email')
                ->label('Kirim Ulang Email')
                ->icon('heroicon-o-envelope')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Kirim Ulang Konfirmasi via Email?')
                ->modalDescription(fn (): string => "Email konfirmasi akan dikirim ke {$this->record->email}. Pastikan Anda sudah menekan tombol Simpan jika baru mengubah data.")
                ->action(function () {
                    try {
                        $this->record->refresh()->loadMissing('screeningSetting');
                        Mail::to($this->record->email)->send(new ScreeningConfirmationMail($this->record));

                        Notification::make()
                            ->title('Email konfirmasi berhasil dikirim ulang!')
                            ->body("Terkirim ke {$this->record->email}.")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Log::error("Gagal kirim ulang email screening #{$this->record->id}: " . $e->getMessage());

                        Notification::make()
                            ->title('Gagal mengirim email konfirmasi.')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Actions\DeleteAction::make(),
        ];
    }
}
