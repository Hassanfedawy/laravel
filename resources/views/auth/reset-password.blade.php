<!-- resources/views/auth/reset-password.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <form method="POST" action="{{ route('password.update') }}" class="bg-white p-6 rounded shadow-md w-full max-w-md">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ request()->email }}">

        <h2 class="text-2xl mb-4 text-center font-bold">Reset Password</h2>

        @if ($errors->any())
            <div class="mb-4 text-red-500">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <input type="password" name="password" placeholder="New password"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="password" name="password_confirmation" placeholder="Confirm new password"
               class="w-full mb-4 p-2 border rounded" required>

        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
            Reset Password
        </button>

        <p class="mt-4 text-center">
            <a href="{{ route('login.form') }}" class="text-blue-600 underline">Back to login</a>
        </p>
    </form>
</body>
</html>
