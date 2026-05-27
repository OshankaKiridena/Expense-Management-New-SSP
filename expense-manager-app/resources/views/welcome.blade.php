<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white p-5 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">

            <h1 class="text-3xl font-bold">
                Expense Manager
            </h1>

            <div class="space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="bg-white text-blue-700 px-5 py-2 rounded-lg font-semibold hover:bg-gray-200">
                        Dashboard
                    </a>
                @else
                    <a href="/user/login"
                       class="bg-white text-blue-700 px-5 py-2 rounded-lg font-semibold hover:bg-gray-200">
                        Login
                    </a>

                    <a href="/register"
                       class="bg-yellow-400 text-black px-5 py-2 rounded-lg font-semibold hover:bg-yellow-300">
                        Register
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container mx-auto mt-20 px-6">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <!-- Left -->
            <div>
                <h2 class="text-5xl font-bold text-gray-800 leading-tight">
                    Smart Expense <br> Management System
                </h2>

                <p class="mt-6 text-lg text-gray-600">
                    Track your expenses, manage categories,
                    monitor spending, and control finances
                    easily with a modern dashboard.
                </p>

                <div class="mt-8 space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="bg-blue-700 text-white px-6 py-3 rounded-lg text-lg hover:bg-blue-800">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="/register"
                           class="bg-blue-700 text-white px-6 py-3 rounded-lg text-lg hover:bg-blue-800">
                            Get Started
                        </a>

                        <a href="/user/login"
                           class="border border-blue-700 text-blue-700 px-6 py-3 rounded-lg text-lg hover:bg-blue-100">
                            Login
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right -->
            <div>
                <img
                    src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=1200&auto=format&fit=crop"
                    class="rounded-2xl shadow-2xl"
                    alt="Expense Management">
            </div>

        </div>

    </section>

    <!-- Features -->
    <section class="container mx-auto mt-24 px-6 mb-20">

        <h2 class="text-4xl font-bold text-center mb-14">
            System Features
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="text-2xl font-bold mb-4">
                    Expense Tracking
                </h3>

                <p class="text-gray-600">
                    Add, edit, update, and delete expenses easily.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="text-2xl font-bold mb-4">
                    User Management
                </h3>

                <p class="text-gray-600">
                    Admin can manage users and monitor activity.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h3 class="text-2xl font-bold mb-4">
                    Reports & Analytics
                </h3>

                <p class="text-gray-600">
                    Visualize financial data with clean dashboards.
                </p>
            </div>

        </div>

    </section>

</body>
</html>