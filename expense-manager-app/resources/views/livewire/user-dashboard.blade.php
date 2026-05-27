<div class="p-8 bg-gray-100 min-h-screen">

    <div class="bg-white p-6 rounded shadow mb-10">

        <div class="flex justify-between items-center">

            <div>

                <h1 class="text-3xl font-bold">
                    User Dashboard
                </h1>

                <p class="mt-2 text-lg">
                    Welcome, {{ auth()->user()->name }}
                </p>

            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('user.summary') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded font-semibold transition">
                    📊 Expense Summary
                </a>
                <a href="{{ route('profile.show') }}"
                   class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded font-semibold transition">
                    Profile & Security (2FA)
                </a>

                <button
                    wire:click="logout"
                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded font-semibold transition">
                    Logout
                </button>
            </div>

        </div>

    </div>

    <!-- Expense Form -->

    <div class="bg-white p-6 rounded shadow mb-10">

        <h2 class="text-2xl font-bold mb-6">
            {{ $editingExpenseId ? 'Edit Expense' : 'Add Expense' }}
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <input
                    type="text"
                    wire:model="title"
                    placeholder="Expense Title"
                    class="border p-3 rounded w-full @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <input
                    type="number"
                    wire:model="amount"
                    placeholder="Amount"
                    class="border p-3 rounded w-full @error('amount') border-red-500 @enderror">
                @error('amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <select
                    wire:model="category_id"
                    class="border p-3 rounded w-full @error('category_id') border-red-500 @enderror">

                    <option value="">Select Category</option>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>
                @error('category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="mt-6 flex gap-3">

            @if($editingExpenseId)

                <button
                    wire:click="updateExpense"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded">
                    Update Expense
                </button>

                <button
                    wire:click="resetForm"
                    class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded">
                    Cancel
                </button>

            @else

                <button
                    wire:click="saveExpense"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded">
                    Save Expense
                </button>

            @endif

        </div>

    </div>

    <!-- Expense Table -->

    <div class="bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6">
            My Expenses
        </h2>

        <table class="w-full border-collapse border">

            <thead>

                <tr class="bg-gray-200">

                    <th class="border p-3">Title</th>

                    <th class="border p-3">Amount</th>

                    <th class="border p-3">Category</th>

                    <th class="border p-3">Actions</th>

                </tr>

            </thead>

            <tbody>

                @foreach($expenses as $expense)

                    <tr class="hover:bg-gray-50">

                        <td class="border p-3">
                            {{ $expense->title }}
                        </td>

                        <td class="border p-3">
                            Rs. {{ $expense->amount }}
                        </td>

                        <td class="border p-3">
                            {{ $expense->category->name ?? 'N/A' }}
                        </td>

                        <td class="border p-3">
                            <div class="flex gap-2 justify-center">

                                <button
                                    wire:click="editExpense({{ $expense->id }})"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                                    Edit
                                </button>

                                <button
                                    wire:click="deleteExpense({{ $expense->id }})"
                                    wire:confirm="Are you sure you want to delete this expense?"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    Delete
                                </button>

                            </div>
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>
