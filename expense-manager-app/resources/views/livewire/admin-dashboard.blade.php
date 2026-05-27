<div class="p-8 bg-gray-100 min-h-screen">

    <div class="flex justify-between items-center mb-8">

        <h1 class="text-3xl font-bold">
            Admin Dashboard
        </h1>

        <div class="flex items-center gap-4">
            <a href="{{ route('profile.show') }}"
               class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded font-semibold transition">
                Profile & Security (2FA)
            </a>

            <button
                wire:click="logout"
                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded font-semibold transition">
                Logout
            </button>
        </div>

    </div>

    <!-- Statistics -->

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-2xl font-bold mb-2">
                Total Users
            </h2>

            <p class="text-4xl text-blue-500">
                {{ $totalUsers }}
            </p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-2xl font-bold mb-2">
                Total Expenses
            </h2>

            <p class="text-4xl text-green-500">
                {{ $totalExpenses }}
            </p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-2xl font-bold mb-2">
                Categories
            </h2>

            <p class="text-4xl text-red-500">
                {{ $totalCategories }}
            </p>
        </div>

    </div>

    <!-- Expense Section -->

    <div class="bg-white p-6 rounded shadow mb-10">

        <h2 class="text-2xl font-bold mb-6">
            Expense Management
        </h2>

        <div class="flex flex-wrap gap-4 mb-6">

            <input
                type="text"
                wire:model="title"
                placeholder="Expense Title"
                class="border p-2 rounded"
            >

            <input
                type="number"
                wire:model="amount"
                placeholder="Amount"
                class="border p-2 rounded"
            >

            <select
                wire:model="category_id"
                class="border p-2 rounded"
            >
                <option value="">
                    Select Category
                </option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>

                @endforeach

            </select>

            @if($editingExpenseId)

                <button
                    wire:click="updateExpense"
                    class="bg-yellow-500 text-white px-4 py-2 rounded"
                >
                    Update Expense
                </button>

            @else

                <button
                    wire:click="saveExpense"
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Save Expense
                </button>

            @endif

        </div>

        <table class="w-full border-collapse border">

            <thead>

                <tr class="bg-gray-200">

                    <th class="border p-2">
                        Title
                    </th>

                    <th class="border p-2">
                        Amount
                    </th>

                    <th class="border p-2">
                        Category
                    </th>

                    <th class="border p-2">
                        User
                    </th>

                    <th class="border p-2">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($expenses as $expense)

                    <tr>

                        <td class="border p-2">
                            {{ $expense->title }}
                        </td>

                        <td class="border p-2">
                            {{ $expense->amount }}
                        </td>

                        <td class="border p-2">
                            {{ $expense->category->name }}
                        </td>

                        <td class="border p-2">
                            {{ $expense->user->name }}
                        </td>

                        <td class="border p-2 flex gap-2">

                            <button
                                wire:click="editExpense({{ $expense->id }})"
                                class="bg-yellow-500 text-white px-3 py-1 rounded"
                            >
                                Edit
                            </button>

                            <button
                                wire:click="deleteExpense({{ $expense->id }})"
                                class="bg-red-500 text-white px-3 py-1 rounded"
                            >
                                Delete
                            </button>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <!-- User Section -->

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6">
            User Management
        </h2>

        <div class="flex flex-wrap gap-4 mb-6">

            <input
                type="text"
                wire:model="name"
                placeholder="Name"
                class="border p-2 rounded"
            >

            <input
                type="email"
                wire:model="email"
                placeholder="Email"
                class="border p-2 rounded"
            >

            <input
                type="password"
                wire:model="password"
                placeholder="Password"
                class="border p-2 rounded"
            >

            <select
                wire:model="role"
                class="border p-2 rounded"
            >

                <option value="">
                    Select Role
                </option>

                <option value="admin">
                    Admin
                </option>

                <option value="user">
                    User
                </option>

            </select>

            @if($editingUserId)

                <button
                    wire:click="updateUser"
                    class="bg-yellow-500 text-white px-4 py-2 rounded"
                >
                    Update User
                </button>

            @else

                <button
                    wire:click="saveUser"
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Save User
                </button>

            @endif

        </div>

        <table class="w-full border-collapse border">

            <thead>

                <tr class="bg-gray-200">

                    <th class="border p-2">
                        Name
                    </th>

                    <th class="border p-2">
                        Email
                    </th>

                    <th class="border p-2">
                        Role
                    </th>

                    <th class="border p-2">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($users as $user)

                    <tr>

                        <td class="border p-2">
                            {{ $user->name }}
                        </td>

                        <td class="border p-2">
                            {{ $user->email }}
                        </td>

                        <td class="border p-2">
                            {{ $user->role }}
                        </td>

                        <td class="border p-2 flex gap-2">

                            <button
                                wire:click="editUser({{ $user->id }})"
                                class="bg-yellow-500 text-white px-3 py-1 rounded"
                            >
                                Edit
                            </button>

                            <button
                                wire:click="deleteUser({{ $user->id }})"
                                class="bg-red-500 text-white px-3 py-1 rounded"
                            >
                                Delete
                            </button>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <!-- Category Section -->

    <div class="bg-white p-6 rounded shadow mt-10">

        <h2 class="text-2xl font-bold mb-6">
            Category Management
        </h2>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-wrap gap-4 mb-6 items-start">

            <div>
                <input
                    type="text"
                    wire:model="categoryName"
                    placeholder="Category Name"
                    class="border p-2 rounded @error('categoryName') border-red-500 @enderror"
                >
                @error('categoryName')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Color</label>
                    <input
                        type="color"
                        wire:model="categoryColor"
                        class="w-10 h-10 rounded border cursor-pointer"
                    >
                </div>
            </div>

            @if($editingCategoryId)

                <button
                    wire:click="updateCategory"
                    class="bg-yellow-500 text-white px-4 py-2 rounded"
                >
                    Update Category
                </button>

                <button
                    wire:click="$set('editingCategoryId', null)"
                    class="bg-gray-400 text-white px-4 py-2 rounded"
                >
                    Cancel
                </button>

            @else

                <button
                    wire:click="saveCategory"
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Add Category
                </button>

            @endif

        </div>

        <table class="w-full border-collapse border">

            <thead>

                <tr class="bg-gray-200">

                    <th class="border p-2 text-left">Name</th>

                    <th class="border p-2 text-left">Color</th>

                    <th class="border p-2 text-left">Expenses</th>

                    <th class="border p-2 text-left">Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach($categories as $category)

                    <tr>

                        <td class="border p-2">
                            {{ $category->name }}
                        </td>

                        <td class="border p-2">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded"
                                    style="background-color: {{ $category->color ?? '#6366f1' }}"
                                ></div>
                                <span class="text-sm text-gray-500">{{ $category->color ?? 'N/A' }}</span>
                            </div>
                        </td>

                        <td class="border p-2">
                            {{ count($category->expenses ?? []) }}
                        </td>

                        <td class="border p-2 flex gap-2">

                            <button
                                wire:click="editCategory({{ $category->id }})"
                                class="bg-yellow-500 text-white px-3 py-1 rounded"
                            >
                                Edit
                            </button>

                            <button
                                wire:click="deleteCategory({{ $category->id }})"
                                wire:confirm="Are you sure? This cannot be undone."
                                class="bg-red-500 text-white px-3 py-1 rounded"
                            >
                                Delete
                            </button>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>