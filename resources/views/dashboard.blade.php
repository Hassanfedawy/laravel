<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>

    {{-- Show user's name --}}
    @auth
        <div>
            <h2>Welcome, {{ auth()->user()->name }}!</h2>

            {{-- Sign out button --}}
          <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Sign Out</button>
</form>

        </div>
    @endauth

    {{-- Show JWT token --}}
    @if (session('jwt_token'))
        <div>
            <strong>JWT Token:</strong><br>
            <code>{{ session('jwt_token') }}</code>
        </div>
    @endif

</body>
</html>
