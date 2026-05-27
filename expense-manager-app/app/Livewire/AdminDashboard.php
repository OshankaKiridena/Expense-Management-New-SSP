<?php

namespace App\Livewire;

use Livewire\Component;
use App\Traits\ApiRequestHelper;

class AdminDashboard extends Component
{
    use ApiRequestHelper;

    public $totalUsers;
    public $totalExpenses;
    public $totalCategories;

    public $expenses;
    public $categories;
    public $users;

    // Expense Properties
    public $title;
    public $amount;
    public $category_id;

    // User Properties
    public $name;
    public $email;
    public $password;
    public $role;

    // Edit IDs
    public $editingExpenseId = null;
    public $editingUserId    = null;
    public $editingCategoryId = null;

    // Category Properties
    public $categoryName;
    public $categoryColor = '#6366f1';

    public function mount()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return redirect('/admin/login');
        }

        $this->loadData();
    }

    public function loadData()
    {
        // Stats
        $responseStats = $this->callApi('GET', '/admin/stats');
        if ($responseStats->successful()) {
            $stats = $responseStats->json();
            $this->totalUsers = $stats['total_users'] ?? 0;
            $this->totalExpenses = $stats['total_expenses'] ?? 0;
            $this->totalCategories = $stats['total_categories'] ?? 0;
        }

        // Expenses
        $responseExpenses = $this->callApi('GET', '/expenses', ['all' => 1]);
        if ($responseExpenses->successful()) {
            $this->expenses = json_decode($responseExpenses->body())->data;
        } else {
            $this->expenses = [];
        }

        // Categories
        $responseCategories = $this->callApi('GET', '/categories', ['all' => 1]);
        if ($responseCategories->successful()) {
            $this->categories = json_decode($responseCategories->body())->data;
        } else {
            $this->categories = [];
        }

        // Users
        $responseUsers = $this->callApi('GET', '/users', ['all' => 1]);
        if ($responseUsers->successful()) {
            $this->users = json_decode($responseUsers->body())->data;
        } else {
            $this->users = [];
        }
    }

    // =========================
    // Expense CRUD
    // =========================

    public function saveExpense()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category_id' => 'required',
        ]);

        $response = $this->callApi('POST', '/expenses', [
            'title' => $this->title,
            'amount' => $this->amount,
            'category_id' => $this->category_id,
            'user_id' => auth()->id(),
            'expense_date' => now()->toDateString(),
        ]);

        if ($response->successful()) {
            session()->flash('success', 'Expense Added Successfully');
        } else {
            $errors = $response->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        }

        $this->loadData();
        $this->title = '';
        $this->amount = '';
        $this->category_id = '';
    }

    public function deleteExpense($id)
    {
        $this->callApi('DELETE', "/expenses/{$id}");
        $this->loadData();
    }

    public function editExpense($id)
    {
        $response = $this->callApi('GET', "/expenses/{$id}");
        if ($response->successful()) {
            $expense = json_decode($response->body())->data;
            $this->editingExpenseId = $expense->id;
            $this->title = $expense->title;
            $this->amount = $expense->amount;
            $this->category_id = $expense->category_id;
        }
    }

    public function updateExpense()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category_id' => 'required',
        ]);

        $response = $this->callApi('PUT', "/expenses/{$this->editingExpenseId}", [
            'title' => $this->title,
            'amount' => $this->amount,
            'category_id' => $this->category_id,
        ]);

        if ($response->successful()) {
            session()->flash('success', 'Expense Updated Successfully');
        } else {
            $errors = $response->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        }

        $this->loadData();
        $this->editingExpenseId = null;
        $this->title = '';
        $this->amount = '';
        $this->category_id = '';
    }

    // =========================
    // User CRUD
    // =========================

    public function saveUser()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);

        $response = $this->callApi('POST', '/users', [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'role' => $this->role,
        ]);

        if ($response->successful()) {
            session()->flash('success', 'User Added Successfully');
        } else {
            $errors = $response->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        }

        $this->loadData();
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = '';
    }

    public function deleteUser($id)
    {
        $this->callApi('DELETE', "/users/{$id}");
        $this->loadData();
    }

    public function editUser($id)
    {
        $response = $this->callApi('GET', "/users/{$id}");
        if ($response->successful()) {
            $user = json_decode($response->body())->data;
            $this->editingUserId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->role;
        }
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|in:admin,user',
        ]);

        $response = $this->callApi('PUT', "/users/{$this->editingUserId}", [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        if ($response->successful()) {
            session()->flash('success', 'User Updated Successfully');
        } else {
            $errors = $response->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        }

        $this->loadData();
        $this->editingUserId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = '';
    }

    // =========================
    // Category CRUD
    // =========================

    public function saveCategory()
    {
        $this->validate([
            'categoryName'  => 'required|string|max:255',
            'categoryColor' => 'required|string',
        ]);

        $response = $this->callApi('POST', '/categories', [
            'name'  => $this->categoryName,
            'color' => $this->categoryColor,
        ]);

        if ($response->successful()) {
            session()->flash('success', 'Category added successfully.');
        } else {
            $errors = $response->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        }

        $this->loadData();
        $this->categoryName  = '';
        $this->categoryColor = '#6366f1';
    }

    public function editCategory($id)
    {
        $response = $this->callApi('GET', "/categories/{$id}");
        if ($response->successful()) {
            $category = json_decode($response->body())->data;
            $this->editingCategoryId = $category->id;
            $this->categoryName      = $category->name;
            $this->categoryColor     = $category->color ?? '#6366f1';
        }
    }

    public function updateCategory()
    {
        $this->validate([
            'categoryName'  => 'required|string|max:255',
            'categoryColor' => 'required|string',
        ]);

        $response = $this->callApi('PUT', "/categories/{$this->editingCategoryId}", [
            'name'  => $this->categoryName,
            'color' => $this->categoryColor,
        ]);

        if ($response->successful()) {
            session()->flash('success', 'Category updated successfully.');
        } else {
            $errors = $response->json('errors') ?? [];
            foreach ($errors as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        }

        $this->loadData();
        $this->editingCategoryId = null;
        $this->categoryName  = '';
        $this->categoryColor = '#6366f1';
    }

    public function deleteCategory($id)
    {
        $this->callApi('DELETE', "/categories/{$id}");
        $this->loadData();
    }

    public function logout()
    {
        \Illuminate\Support\Facades\Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('/');
    }

    public function render()
    {
        return view('livewire.admin-dashboard');
    }
}