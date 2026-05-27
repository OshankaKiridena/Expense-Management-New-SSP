<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4 w-full">
    <div class="grid md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden max-w-5xl w-full m-4">
        <!-- Left Side -->
        <div class="bg-blue-700 text-white p-12 flex flex-col justify-center">
            <h1 class="text-5xl font-bold mb-6">
                Expense Manager
            </h1>
            <p class="text-lg text-blue-100 mb-8">
                Manage your finances smarter with real-time
                expense tracking, analytics, and secure access.
            </p>
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">✔</span>
                    <span>Track Daily Expenses</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-2xl">✔</span>
                    <span>Secure User Authentication</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-2xl">✔</span>
                    <span>Powerful Dashboard Analytics</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-2xl">✔</span>
                    <span>Role Based Access</span>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div class="p-12 flex flex-col justify-center">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-bold text-gray-800">
                    Welcome Back
                </h2>
                <p class="text-gray-500 mt-2">
                    Login to continue managing your expenses
                </p>
            </div>

            <form wire:submit="login">
                <!-- Email -->
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2 font-semibold">
                        Email Address
                    </label>
                    <input
                        type="email"
                        wire:model="email"
                        required
                        class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none @error('email') border-red-500 focus:ring-red-500 @enderror"
                        placeholder="Enter your email">
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-gray-700 font-semibold mb-0">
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
                        class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none @error('password') border-red-500 focus:ring-red-500 @enderror"
                        placeholder="Enter your password">
                    @error('password')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-xl text-lg font-semibold transition">
                    Login
                </button>
            </form>

            <!-- Register -->
            <div class="text-center mt-6 flex justify-between items-center px-2">
                <p class="text-gray-600 text-sm">
                    Don't have an account?
                    <a href="/register"
                       class="text-blue-600 font-semibold hover:underline">
                        Register
                    </a>
                </p>
                <a href="/admin/login" class="text-gray-500 hover:underline text-sm font-semibold">
                    Admin Login
                </a>
            </div>
        </div>
    </div>
</div>
