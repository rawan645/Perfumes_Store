<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reset Password - NOTED</title>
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
        <h2 class="text-3xl font-serif text-[#2c2c2c] mb-6 text-center">Reset Password</h2>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm text-[#2c2c2c]">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- New Password -->
            <div class="mt-4">
                <label for="password" class="block text-sm text-[#2c2c2c]">New Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-1 w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Confirm New Password -->
            <div class="mt-4">
                <label for="password_confirmation" class="block text-sm text-[#2c2c2c]">Confirm New Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="mt-1 w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]">
            </div>

            <div class="mt-6">
                <button type="submit" class="w-full py-2 bg-[#2c2c2c] text-white rounded-md hover:bg-black transition duration-200">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</body>

</html>