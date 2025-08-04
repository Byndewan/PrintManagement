<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name', 'Print Management') }} - @yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @stack('scripts')
</head>
<body class="font-inter antialiased bg-gradient-to-br from-blue-50 to-gray-50 min-h-screen">
    @yield('content')

    @if(session()->has('success'))
        <div class="fixed bottom-6 right-6 z-50 transition-all duration-300 ease-in-out">
            <div class="bg-emerald-500 text-white px-5 py-3 rounded-xl shadow-xl flex items-center space-x-3 max-w-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.fixed.bottom-6.right-6').classList.add('opacity-0', 'translate-y-4');
                setTimeout(() => {
                    document.querySelector('.fixed.bottom-6.right-6').remove();
                }, 300);
            }, 3000);
        </script>
    @endif

    @if($errors->any())
        <div class="fixed bottom-6 right-6 z-50 transition-all duration-300 ease-in-out">
            <div class="bg-rose-500 text-white px-5 py-3 rounded-xl shadow-xl flex items-start space-x-3 max-w-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <div class="font-medium">There were errors with your submission:</div>
                    <ul class="list-disc list-inside text-sm space-y-1 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <script>
            setTimeout(() => {
                document.querySelector('.fixed.bottom-6.right-6').classList.add('opacity-0', 'translate-y-4');
                setTimeout(() => {
                    document.querySelector('.fixed.bottom-6.right-6').remove();
                }, 300);
            }, 5000);
        </script>
    @endif
</body>
</html>
