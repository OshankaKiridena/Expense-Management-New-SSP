<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

        <div class="grid md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden max-w-5xl w-full">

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

            <div class="p-12">

                <div class="text-center mb-10">

                    <h2 class="text-4xl font-bold text-gray-800">
                        Welcome Back
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Login to continue managing your expenses
                    </p>

                </div>

                <x-validation-errors class="mb-4" />

                @session('status')
                    <div class="mb-4 font-medium text-sm text-green-600">
                        {{ $value }}
                    </div>
                @endsession

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2 font-semibold">
                            Email Address
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Enter your email">
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2 font-semibold">
                            Password
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            placeholder="Enter your password">
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            <span class="ml-2 text-sm text-gray-600">
                                Remember me
                            </span>
                        </label>
                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-xl text-lg font-semibold transition">
                        Login
                    </button>
                </form>

                <!-- Register -->
                <div class="text-center mt-6">
                    <p class="text-gray-600">
                        Don't have an account?
                        <a href="{{ route('register') }}"
                           class="text-blue-600 font-semibold hover:underline">
                            Register
                        </a>
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-guest-layout>