<!-- resources/views/auth/forgot-password.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <form method="POST" action="{{ route('password.email') }}" class="bg-white p-6 rounded shadow-md w-full max-w-md">
        @csrf

        <h2 class="text-2xl mb-4 text-center font-bold">Forgot Password</h2>

        @if (session('status'))
            <div class="mb-4 text-green-500">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-red-500">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <input type="email" name="email" placeholder="Enter your email"
               class="w-full mb-4 p-2 border rounded" required>

        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
            Send Reset Link
        </button>

        <p class="mt-4 text-center">
            <a href="{{ route('login.form') }}" class="text-blue-600 underline">Back to login</a>
        </p>
    </form>
</body>
</html>
