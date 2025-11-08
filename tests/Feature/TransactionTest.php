<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Livewire\Livewire;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test user
        $this->user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_can_see_transaction_list()
    {
        $this->actingAs($this->user);
        
        // Create some test transactions
        Transaction::factory()->count(3)->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Daftar Transaksi');
    }

    public function test_can_create_transaction()
    {
        $this->actingAs($this->user);
        
        $newTransaction = [
            'title' => 'New transaction',
            'notes' => 'Transaction description',
            'amount' => 50000,
            'currency' => 'IDR',
            'date' => now()->format('Y-m-d'),
            'is_settled' => false,
        ];
        
        Livewire::test('home-livewire')
            ->set('addTodoTitle', $newTransaction['title'])
            ->set('addTodoDescription', $newTransaction['notes'])
            ->call('addTodo');

        $this->assertDatabaseHas('transactions', [
            'title' => $newTransaction['title'],
            'notes' => $newTransaction['notes'],
            'user_id' => $this->user->id,
        ]);
    }

    public function test_can_edit_transaction()
    {
        $this->actingAs($this->user);

        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Original title',
            'notes' => 'Original notes',
        ]);

        Livewire::test('home-livewire')
            ->call('prepareEditTodo', $transaction->id)
            ->set('editTodoTitle', 'Updated title')
            ->set('editTodoDescription', 'Updated notes')
            ->call('editTodo');

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'title' => 'Updated title',
            'notes' => 'Updated notes',
        ]);
    }

    public function test_can_delete_transaction()
    {
        $this->actingAs($this->user);

        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test('home-livewire')
            ->call('prepareDeleteTodo', $transaction->id)
            ->call('deleteTodo');

        $this->assertDatabaseMissing('transactions', [
            'id' => $transaction->id,
        ]);
    }

    public function test_user_can_only_see_own_transactions()
    {
        $this->actingAs($this->user);

        // Create transactions for current user
        Transaction::factory()->count(2)->create([
            'user_id' => $this->user->id,
        ]);

        // Create transactions for another user
        $otherUser = User::factory()->create();
        Transaction::factory()->count(3)->create([
            'user_id' => $otherUser->id,
        ]);

        Livewire::test('home-livewire')
            ->assertCount('todos', 2); // Should only see own transactions
    }

    public function test_can_mark_transaction_as_settled()
    {
        $this->actingAs($this->user);

        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
            'is_settled' => false,
        ]);

        Livewire::test('home-livewire')
            ->call('toggleTodoStatus', $transaction->id);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'is_settled' => true,
        ]);
    }

    public function test_can_upload_receipt()
    {
        $this->actingAs($this->user);

        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
        ]);

        Livewire::test('transaction-detail-livewire', ['transaction_id' => $transaction->id])
            ->set('cover', 'test-receipt.jpg')
            ->call('editCoverTodo');

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'receipt' => 'receipts/test-receipt.jpg',
        ]);
    }

    public function test_redirects_to_login_if_unauthenticated()
    {
        $response = $this->get('/');
        $response->assertRedirect('/auth/login');
    }
}