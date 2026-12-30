<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $ingatSaya = false;

    public function mount(): void
    {
        if (User::query()->doesntExist()) {
            User::query()->create([
                'name' => 'Pentadbir Al-Hidayah',
                'email' => 'admin@alhidayahquran.my',
                'password' => 'password123',
                'email_verified_at' => now(),
            ]);
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'email.required' => 'Sila masukkan alamat emel pentadbir.',
            'email.email' => 'Format alamat emel tidak sah.',
            'password.required' => 'Sila masukkan kata laluan.',
        ];
    }

    public function logMasuk(): void
    {
        $this->validate();

        $throttleKey = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percubaan log masuk. Sila cuba lagi dalam {$seconds} saat.",
            ]);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->ingatSaya)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Emel atau kata laluan tidak sepadan dengan rekod kami.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        session()->regenerate();

        $this->redirectIntended(default: route('admin.dashboard'));
    }

    public function render(): View
    {
        return view('livewire.admin.login');
    }
}
