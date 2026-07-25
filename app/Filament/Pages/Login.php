<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;

class Login extends BaseLogin
{
    protected function getEmailFormComponent(): TextInput
    {
        return TextInput::make('username')
            ->label('Username')
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'username' => $data['username'],
            'password' => $data['password'],
        ];
    }

    public function authenticate(): ?LoginResponse
    {
        $response = parent::authenticate();

        if (! $response) {
            return null; // login gagal (password salah dll), biarkan Filament tampilkan errornya
        }

        $user = Filament::auth()->user();

        if ($user->role === UserRole::Kasir) {
            Filament::auth()->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            $this->redirect('/');
            return null;
        }

        if ($user->role !== UserRole::Admin) {
            Filament::auth()->logout();
            $this->throwFailureValidationException();
        }

        return $response;
    }
}