<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <form method="POST" action="{{ route('register') }}" class="bg-white p-6 rounded shadow-md w-full max-w-md">
        @csrf

        <h2 class="text-2xl mb-4 text-center font-bold">Register</h2>

        @if ($errors->any())
            <div class="mb-4 text-red-500">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <input type="text" name="name" placeholder="Name" value="{{ old('name') }}"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="text" name="mobile" placeholder="Mobile Number" value="{{ old('mobile') }}"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="text" name="national_id" placeholder="National ID" value="{{ old('national_id') }}"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="date" name="birth_date" placeholder="Birth Date" value="{{ old('birth_date') }}"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full mb-4 p-2 border rounded" required>

        <input type="password" name="password_confirmation" placeholder="Confirm Password"
               class="w-full mb-4 p-2 border rounded" required>

        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">
            Register
        </button>

        <p class="mt-4 text-center">
            Already have an account?
            <a href="{{ route('login.form') }}" class="text-blue-600 underline">Login</a>
        </p>
    </form>
</body>
</html>
