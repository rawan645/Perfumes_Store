<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - NOTED</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #fdf3ec;
            font-family: 'Segoe UI', sans-serif;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-xl">
        <h2 class="text-4xl font-serif text-[#2c2c2c] mb-6 text-center">Welcome Back</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm text-[#2c2c2c]">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label for="password" class="block text-sm text-[#2c2c2c]">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-1 w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between mt-4">
                <label class="flex items-center text-sm text-[#2c2c2c]">
                    <input type="checkbox" name="remember" class="mr-2 rounded"> Remember Me
                </label>

                <a href="{{ route('password.request') }}" class="text-sm text-gray-600 hover:text-[#2c2c2c] underline">
                    Forgot Password?
                </a>
            </div>

            <div class="mt-6">
                <button type="submit" class="w-full py-2 bg-[#2c2c2c] text-white rounded-md hover:bg-black transition duration-200">
                    Log In
                </button>
            </div>

            <div class="mt-4 text-center text-sm text-gray-500">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-[#2c2c2c] font-semibold underline">Register</a>
            </div>
        </form>
    </div>
</body>

</html>