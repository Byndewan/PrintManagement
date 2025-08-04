@extends('layouts.auth')

@section('title', 'QR Login')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-md mx-auto">
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-blue-500 rounded-xl flex items-center justify-center shadow-md mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Operator QR Login</h1>
            <p class="text-gray-500 mt-2">Scan this code with your mobile device to log in</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
            <div id="qr-code" class="flex justify-center mb-6 p-4 bg-white rounded-lg border border-gray-200">
                <!-- QR code will be generated here -->
            </div>

            <div class="flex items-center justify-center space-x-2 mb-4">
                <div class="h-3 w-3 rounded-full bg-blue-400 animate-pulse"></div>
                <div id="countdown" class="text-sm font-medium text-gray-600">5:00</div>
            </div>

            <button id="refresh-qr" class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Generate New Code
            </button>
        </div>

        <div class="text-center mt-6 text-sm text-gray-500">
            Prefer to login with email? <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-500 hover:underline">Sign in here</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let countdownInterval;
    let expiresAt;

    function generateQRCode() {
        fetch('{{ route("qr.token.generate") }}', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            clearInterval(countdownInterval);

            document.getElementById('qr-code').innerHTML = '';
            new QRCode(document.getElementById('qr-code'), {
                text: data.url,
                width: 180,
                height: 180,
                colorDark: "#1e40af",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });

            expiresAt = new Date(data.expires_at).getTime();
            updateCountdown();
            countdownInterval = setInterval(updateCountdown, 1000);
        })
        .catch(error => console.error('Error:', error));
    }

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = expiresAt - now;

        if (distance < 0) {
            clearInterval(countdownInterval);
            document.getElementById('countdown').textContent = 'Expired';
            document.getElementById('countdown').classList.add('text-rose-500');
            return;
        }

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000;

        document.getElementById('countdown').textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

        // Change color when under 1 minute
        if (minutes < 1) {
            document.getElementById('countdown').classList.add('text-amber-500');
            document.getElementById('countdown').classList.remove('text-gray-600');
        }
    }

    generateQRCode();

    document.getElementById('refresh-qr').addEventListener('click', function() {
        this.disabled = true;
        this.innerHTML = `
            <svg class="animate-spin -ml-1 mr-1 h-4 w-4 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Generating...
        `;

        generateQRCode();

        setTimeout(() => {
            this.disabled = false;
            this.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Generate New Code
            `;
        }, 1000);
    });
});
</script>
@endsection
