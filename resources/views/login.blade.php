<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Login - D`Mac Chicken Crunch</title>
</head>
<body>
    

<div class="h-screen flex flex-col bg-gray-100">

    <div class="flex-1 flex items-center justify-center">
        
        <div class="panel-login bg-white p-8 rounded-xl shadow-xl shadow-red-500/20 w-full max-w-md">
    
            <img src="{{ asset('img/DmacLogo.png') }}" alt="Logo D'Mac" class="w-50 h-auto mx-auto mb-6 object-contain">
        
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-4">
                @csrf
        
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Username</label>
                    <input type="text" placeholder="Input your username" required name="username"
                        class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    @error('username')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Password</label>
                    <input type="password" placeholder="Input your password" required name="password"
                        class="border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500">
                </div>

                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-lg mt-4 shadow-md transition-colors">
                    Login
                </button>
        
            </form>
        </div>
    </div>

    <div class="bg-red-500 h-16 w-full"></div>

</div>
</body>
</html>