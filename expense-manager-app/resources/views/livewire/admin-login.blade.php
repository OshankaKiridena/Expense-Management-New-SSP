<div class="bg-gray-900 flex items-center justify-center min-h-screen w-full">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-10 m-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800">
                Admin Panel
            </h1>
            <p class="text-gray-500 mt-2">
                Expense Management System
            </p>
        </div>

        <form wire:submit="login">
            <div class="mb-5">
                <label class="block mb-2 font-semibold text-gray-700">
                    Admin Email
                </label>
                <input
                    type="email"
                    wire:model="email"
                    required
                    class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 @error('email') border-red-500 focus:ring-red-500 @enderror"
                    placeholder="Enter admin email">
                @error('email')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <label class="block font-semibold text-gray-700 mb-0">
                        Password
                    </label>
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">
                        Forgot your password?
                    </a>
                </div>
                <input
                    type="password"
                    wire:model="password"
                    required
                    class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-800 @error('password') border-red-500 focus:ring-red-500 @enderror"
                    placeholder="Enter password">
                @error('password')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-gray-900 text-white py-3 rounded-lg hover:bg-black font-semibold transition">
                Admin Login
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="/user/login"
               class="text-blue-600 hover:underline">
                User Login
            </a>
        </div>
    </div>
</div>
