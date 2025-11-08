<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Todo;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TransactionMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_todos_can_be_migrated_to_transactions()
    {
        // Create some todos
        $todos = Todo::factory()->count(3)->create([
            'user_id' => $this->user->id,
            'title' => 'Test Todo',
            'description' => 'Test Description',
            'is_finished' => true,
            'cover' => 'covers/test.jpg',
        ]);

        // Run the migration
        $this->artisan('migrate');

        // Verify transactions table exists
        $this->assertTrue(Schema::hasTable('transactions'));

        // Verify todo data was copied to transactions
        foreach ($todos as $todo) {
            $this->assertDatabaseHas('transactions', [
                'user_id' => $todo->user_id,
                'title' => $todo->title,
                'notes' => $todo->description,
                'is_settled' => $todo->is_finished,
                'receipt' => $todo->cover,
            ]);
        }
    }

    public function test_both_models_work_after_migration()
    {
        $this->artisan('migrate');

        // Create a todo
        $todo = Todo::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Test Todo',
            'description' => 'Test Description',
        ]);

        // Create a transaction
        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Test Transaction',
            'notes' => 'Test Notes',
            'amount' => 50000,
            'currency' => 'IDR',
        ]);

        // Verify both exist
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Test Todo',
        ]);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'title' => 'Test Transaction',
            'amount' => 50000,
        ]);
    }
}