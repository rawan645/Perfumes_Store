<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NOTED</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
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
    <div class="max-w-4xl w-full bg-white shadow-xl rounded-3xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Left Section - Brand Info -->
        <div class="bg-[#fdf3ec] flex flex-col justify-center items-center p-10">
            <h2 class="text-5xl font-serif text-[#2c2c2c] mb-4">Welcome to <span class="block font-bold">NOTED</span></h2>
            <p class="text-[#2c2c2c] text-base text-center">Create an account to explore our exclusive beauty kits and offers.</p>
        </div>

        <!-- Right Section - Form -->
        <div class="p-8">
            <h2 class="text-3xl font-serif text-[#2c2c2c] mb-6">Register</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm text-[#2c2c2c]">Full Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]" />
                    @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <label for="email" class="block text-sm text-[#2c2c2c]">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]" />
                    @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Phone -->
                <div class="mt-4">
                    <label for="phone" class="block text-sm text-[#2c2c2c]">Phone Number</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]" />
                    @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Address -->
                <div class="mt-4">
                    <label for="address" class="block text-sm text-[#2c2c2c]">Address</label>
                    <textarea id="address" name="address" rows="2" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]">{{ old('address') }}</textarea>
                    @error('address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password" class="block text-sm text-[#2c2c2c]">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]" />
                    @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <label for="password_confirmation" class="block text-sm text-[#2c2c2c]">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-[#2c2c2c] focus:border-[#2c2c2c]" />
                    @error('password_confirmation') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-between mt-6">
                    <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-[#2c2c2c] underline">Already have an account?</a>
                    <button type="submit"
                        class="ml-4 px-6 py-2 bg-[#2c2c2c] text-white rounded-md hover:bg-black transition duration-200">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>