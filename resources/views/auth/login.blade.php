<!-- resources/views/auth/login.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded shadow-md w-full max-w-md">
        @csrf

        <h2 class="text-2xl mb-4 text-center font-bold">Login</h2>

        @if (session('success'))
            <div class="mb-4 text-green-500">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-red-500">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full mb-4 p-2 border rounded" required>

        <div class="mb-4 flex justify-between items-center">
            <label class="flex items-center">
                <input type="checkbox" name="remember" class="mr-2"> Remember me
            </label>
            <a href="{{ route('password.request') }}" class="text-blue-600 text-sm">Forgot password?</a>
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
            Login
        </button>

        <p class="mt-4 text-center">
            Don't have an account?
            <a href="{{ route('register.form') }}" class="text-blue-600 underline">Register</a>
        </p>
    </form>
</body>
</html>
