<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\MerchantLocation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class MerchantRegistrationController extends Controller
{
    public function create(): View
    {
        // Wilayah yang sudah ada (mitra terverifikasi dan akun aktif) sebagai saran ejaan di formulir.
        $wilayah = MerchantLocation::whereHas('merchant', function ($m) {
            $m->where('verification_status', 'terverifikasi')
                ->whereHas('user', fn($u) => $u->where('status', 'aktif'));
        });

        return view('auth.register-mitra', [
            'cities'    => (clone $wilayah)->select('city')->distinct()->orderBy('city')->pluck('city'),
            'provinces' => (clone $wilayah)->select('province')->distinct()->orderBy('province')->pluck('province'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:120', 'unique:' . User::class],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{8,11}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'business_name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
        ], [
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
        ]);

        // Tiga baris (user, mitra, lokasi) dibuat bersama; gagal satu, batal semua.
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'role_id' => Role::where('role_name', 'mitra')->value('role_id'),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => Hash::make($data['password']),
            ]);

            $merchant = Merchant::create([
                'user_id' => $user->user_id,
                'business_name' => $data['business_name'],
                'verification_status' => 'menunggu',   // menunggu diperiksa admin (Tabel 3.4 tahap 1)
            ]);

            MerchantLocation::create([
                'merchant_id' => $merchant->merchant_id,
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
            ]);

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
