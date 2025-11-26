<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20', 'unique:'.User::class],
            'wa_number' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'bio' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'wa_number' => $request->wa_number,
            'email' => $request->email,
            'bio' => $request->bio,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // --- MULAI INTEGRASI WHATSAPP ---
        
        // 1. Siapkan Pesan untuk Admin
        $admin_wa = '6285657178694'; // Ganti dengan Nomor WA Admin/Dosen (Tujuan)
        $pesan = "🔔 *Pendaftar Baru!*\n\n" .
                 "Nama: " . $user->name . "\n" .
                 "NIM: " . $user->nim . "\n" .
                 "WA: " . $user->wa_number . "\n\n" .
                 "Mohon cek dashboard untuk verifikasi.";

        // 2. Panggil Fungsi Kirim WA
        $this->sendFonnte($admin_wa, $pesan);

        // --------------------------------

        Auth::login($user);
        return redirect(route('home', absolute: false));
    }

    // Fungsi Tambahan untuk CURL ke Fonnte
    private function sendFonnte($target, $message)
    {
        $token = 'WotC9M8vWAb2g2dsjjou'; // <--- PASTIKAN INI BENAR

        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://api.fonnte.com/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => array(
            'target' => $target,
            'message' => $message,
            'countryCode' => '62', 
          ),
          CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
          ),
          // --- TAMBAHKAN 2 BARIS INI UNTUK LOCALHOST ---
          CURLOPT_SSL_VERIFYHOST => 0,
          CURLOPT_SSL_VERIFYPEER => 0,
          // ---------------------------------------------
        ));

        $response = curl_exec($curl);
        
        // Debugging: Jika error, tampilkan errornya di layar
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
        }
        
        curl_close($curl);

        // Jika ada error cURL, kita bisa log (opsional)
        if (isset($error_msg)) {
            // Log::error($error_msg); 
        }

        return $response;
    }
}