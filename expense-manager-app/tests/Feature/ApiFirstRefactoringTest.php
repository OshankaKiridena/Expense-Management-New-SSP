<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiFirstRefactoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_requests_are_blocked()
    {
        $this->getJson('/api/expenses')->assertStatus(401);
        $this->getJson('/api/summary')->assertStatus(401);
        $this->getJson('/api/admin/stats')->assertStatus(401);
    }

    public function test_regular_user_can_only_see_their_own_expenses()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);

        $category = Category::create(['name' => 'Food', 'color' => '#ff0000']);

        Expense::create([
            'user_id' => $user1->id,
            'category_id' => $category->id,
            'title' => 'User 1 Expense',
            'amount' => 100,
            'expense_date' => now()->toDateString(),
        ]);

        Expense::create([
            'user_id' => $user2->id,
            'category_id' => $category->id,
            'title' => 'User 2 Expense',
            'amount' => 200,
            'expense_date' => now()->toDateString(),
        ]);

        Sanctum::actingAs($user1);

        $response = $this->getJson('/api/expenses?all=1');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.title', 'User 1 Expense');
    }

    public function test_regular_user_cannot_view_or_modify_other_user_expenses()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);

        $category = Category::create(['name' => 'Food', 'color' => '#ff0000']);

        $expense = Expense::create([
            'user_id' => $user2->id,
            'category_id' => $category->id,
            'title' => 'User 2 Expense',
            'amount' => 200,
            'expense_date' => now()->toDateString(),
        ]);

        Sanctum::actingAs($user1);

        $this->getJson("/api/expenses/{$expense->id}")->assertStatus(403);
        $this->putJson("/api/expenses/{$expense->id}", ['title' => 'Hacked'])->assertStatus(403);
        $this->deleteJson("/api/expenses/{$expense->id}")->assertStatus(403);
    }

    public function test_regular_user_cannot_modify_categories()
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Food', 'color' => '#ff0000']);

        Sanctum::actingAs($user);

        $this->postJson('/api/categories', ['name' => 'Travel', 'color' => '#00ff00'])->assertStatus(403);
        $this->putJson("/api/categories/{$category->id}", ['name' => 'Travel Updated'])->assertStatus(403);
        $this->deleteJson("/api/categories/{$category->id}")->assertStatus(403);
    }

    public function test_admin_can_modify_categories()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Food', 'color' => '#ff0000']);

        Sanctum::actingAs($admin);

        $this->postJson('/api/categories', ['name' => 'Travel', 'color' => '#00ff00'])->assertStatus(201);
        $this->putJson("/api/categories/{$category->id}", ['name' => 'Food Updated', 'color' => '#00ffff'])->assertStatus(200);
        $this->deleteJson("/api/categories/{$category->id}")->assertStatus(204);
    }

    public function test_regular_user_cannot_access_user_crud()
    {
        $user = User::factory()->create(['role' => 'user']);
        Sanctum::actingAs($user);

        $this->getJson('/api/users')->assertStatus(403);
        $this->postJson('/api/users', ['name' => 'New User', 'email' => 'new@user.com', 'password' => 'password123'])->assertStatus(403);
    }

    public function test_admin_can_access_user_crud()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $this->getJson('/api/users')->assertStatus(200);
        $this->postJson('/api/users', [
            'name' => 'New User',
            'email' => 'new@user.com',
            'password' => 'password123',
            'role' => 'user'
        ])->assertStatus(201);
    }

    public function test_summary_returns_correct_data()
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Food', 'color' => '#ff0000']);

        Expense::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Lunch',
            'amount' => 50.00,
            'expense_date' => now()->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/summary?year=' . now()->year . '&month=' . now()->month);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'daily_total',
            'monthly_total',
            'yearly_total',
            'daily_breakdown',
            'category_breakdown',
            'yearly_breakdown',
            'available_years',
        ]);

        $response->assertJsonPath('daily_total', 50);
        $response->assertJsonPath('monthly_total', 50);
        $response->assertJsonPath('yearly_total', 50);
    }

    public function test_admin_stats_returns_correct_counts()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $category = Category::create(['name' => 'Food', 'color' => '#ff0000']);

        Expense::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Lunch',
            'amount' => 50.00,
            'expense_date' => now()->toDateString(),
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/admin/stats');
        $response->assertStatus(200);
        $response->assertExactJson([
            'total_users' => 2,
            'total_expenses' => 1,
            'total_categories' => 1,
        ]);
    }
}
