<?php

namespace App\Http\Controllers\QR;

use App\Http\Controllers\Controller;
use App\Models\QrToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QRLoginController extends Controller
{
    public function showQRLoginForm()
    {
        return view('auth.qr-login');
    }

    public function generateToken(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->isOperator()) {
            abort(403);
        }

        QrToken::where('user_id', $user->id)
               ->whereNull('used_at')
               ->where('expired_at', '>', now())
               ->delete();

        $token = Str::random(60);
        $expiresAt = Carbon::now()->addMinutes(5);

        $qrToken = QrToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'expired_at' => $expiresAt,
        ]);

        return response()->json([
            'token' => $token,
            'url' => route('qr.login.verify', ['token' => $token]),
            'expires_at' => $expiresAt->toDateTimeString(),
        ]);
    }

    public function verifyToken($token)
    {
        $qrToken = QrToken::where('token', $token)
                         ->whereNull('used_at')
                         ->where('expired_at', '>', now())
                         ->first();

        if (!$qrToken) {
            return redirect()->route('login')->withErrors([
                'qr_token' => 'Invalid or expired QR token.',
            ]);
        }

        $qrToken->update(['used_at' => now()]);
        Auth::login($qrToken->user);

        return redirect()->route('dashboard');
    }
}
