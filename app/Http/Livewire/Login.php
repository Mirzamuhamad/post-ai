<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Login extends Component
{
    public $email;
    public $password;
    public $name;
    public $password_confirmation;
    public $mode = 'login'; // 'login' or 'register'
    public $isScanning = false;
    public $cardId = '';

    public function startScanning()
    {
        $this->isScanning = true;
    }

    public function cancelScanning()
    {
        $this->isScanning = false;
        $this->cardId = '';
    }

    public function scanCard()
    {
        if (empty($this->cardId)) {
            session()->flash('error', 'Tempelkan kartu pada sensor.');
            return;
        }

        $user = User::where('rfid_card_id', $this->cardId)->first();
        if ($user) {
            Auth::login($user);
            if ($user->role === 'admin') {
                return redirect()->to('/dashboard');
            } elseif ($user->role === 'kitchen') {
                return redirect()->to('/kitchen');
            }
            return redirect()->to('/');
        }
        
        session()->flash('error', 'Kartu (' . $this->cardId . ') tidak dikenali.');
        $this->cardId = '';
    }

    protected function rules()
    {
        if ($this->mode === 'register') {
            return [
                'name' => 'required|string|min:3',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed',
            ];
        }

        return [
            'email' => 'required|email',
            'password' => 'required',
        ];
    }

    protected $messages = [
        'email.unique' => 'Email sudah terdaftar.',
        'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        'name.required' => 'Nama wajib diisi.',
    ];

    public function switchMode($newMode)
    {
        $this->mode = $newMode;
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->to('/dashboard');
            } elseif ($user->role === 'kitchen') {
                return redirect()->to('/kitchen');
            }
            return redirect()->to('/');
        }

        session()->flash('error', 'Kredensial yang Anda masukkan salah.');
    }

    public function register()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        session()->flash('message', 'Registrasi berhasil! Silakan masuk dengan akun baru Anda.');
        $this->switchMode('login');
        $this->email = '';
        $this->password = '';
    }

    public function render()
    {
        // Fetch last 4 unique users who made transactions as "Recent Activity"
        $recentActivities = Transaction::with('user')
            ->select('user_id')
            ->groupBy('user_id')
            ->orderByRaw('MAX(created_at) DESC')
            ->limit(4)
            ->get()
            ->map(function($t) {
                return $t->user;
            })->filter();

        return view('livewire.login', [
            'recentActivities' => $recentActivities
        ])->layout('components.layouts.auth');
    }
}
