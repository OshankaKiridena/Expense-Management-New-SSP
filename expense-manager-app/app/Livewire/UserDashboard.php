<?php

namespace App\Livewire;

use Livewire\Component;
use App\Traits\ApiRequestHelper;

class UserDashboard extends Component
{
    use ApiRequestHelper;

    public $expenses;
    public $categories;

    public $title;
    public $amount;
    public $category_id;

    public $editingExpenseId = null;

    public function mount()
    {
        if (!auth()->check()) {
            return redirect('/user/login');
        }

        $this->loadExpenses();
        $this->loadCategories();
    }

    public function loadExpenses()
    {
        $response = $this->callApi('GET', '/expenses', ['all' => 1]);
        if ($response->successful()) {
            $this->expenses = json_decode($response->body())->data;
        } else {
            $this->expenses = [];
        }
    }

    public function loadCategories()
    {
        $response = $this->callApi('GET', '/categories', ['all' => 1]);
        if ($response->successful()) {
            $this->categories = json_decode($response->body())->data;
        } else {
            $this->categories = [];
        }
    }

    public function saveExpense()
    {
        $this->validate([
            'title'       => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'category_id' => 'required',
        ]);

        $response = $this->callApi('POST', '/expenses', [
            'title'       => $this->title,
            'amount'      => $this->amount,
            'category_id' => $this->category_id,
            'user_id'     => auth()->id(),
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

        $this->loadExpenses();

        $this->resetForm();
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
            'title'       => 'required|string|max:255',
            'amount'      => 'required|numeric|min:0',
            'category_id' => 'required',
        ]);

        $response = $this->callApi('PUT', "/expenses/{$this->editingExpenseId}", [
            'title'       => $this->title,
            'amount'      => $this->amount,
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

        $this->loadExpenses();

        $this->resetForm();
    }

    public function deleteExpense($id)
    {
        $response = $this->callApi('DELETE', "/expenses/{$id}");
        if ($response->successful()) {
            session()->flash('success', 'Expense Deleted Successfully');
        }
        $this->loadExpenses();
    }

    public function resetForm()
    {
        $this->editingExpenseId = null;
        $this->title = '';
        $this->amount = '';
        $this->category_id = '';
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
        return view('livewire.user-dashboard');
    }
}