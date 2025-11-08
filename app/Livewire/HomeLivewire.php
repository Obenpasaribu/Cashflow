<?php

namespace App\Livewire;

use App\Models\Todo;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class HomeLivewire extends Component
{
    public $auth;

    public function mount()
    {
        $this->auth = Auth::user();
    }

    public function render()
    {
        if (Schema::hasTable('transactions')) {
            $items = Transaction::where('user_id', $this->auth->id)
                ->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Calculate totals
            $this->totalIncome = Transaction::where('user_id', $this->auth->id)->income()->sum('amount');
            $this->totalExpense = Transaction::where('user_id', $this->auth->id)->expense()->sum('amount');
            $this->balance = $this->totalIncome - $this->totalExpense;
        } else {
            $items = Todo::where('user_id', $this->auth->id)->orderBy('created_at', 'desc')->get();
        }

        return view('livewire.home-livewire', [
            'todos' => $items,
            'totalIncome' => $this->totalIncome,
            'totalExpense' => $this->totalExpense,
            'balance' => $this->balance,
        ]);
    }

    // Summary properties
    public $totalIncome = 0;
    public $totalExpense = 0;
    public $balance = 0;

    // Add Todo
    public $addTodoTitle;
    public $addTodoDescription;
    public $addTodoType = 'expense';
    public $addTodoAmount = 0;

    public function addTodo()
    {
        $this->validate([
            'addTodoTitle' => 'required|string|max:255',
            'addTodoDescription' => 'required|string',
            'addTodoType' => 'required|in:income,expense',
            'addTodoAmount' => 'required|numeric|min:0',
        ]);

        // Simpan ke database (gunakan transactions jika tersedia)
        if (Schema::hasTable('transactions')) {
            Transaction::create([
                'title' => $this->addTodoTitle,
                'notes' => $this->addTodoDescription,
                'user_id' => $this->auth->id,
                'is_settled' => false,
                'type' => $this->addTodoType,
                'amount' => $this->addTodoAmount,
                'currency' => 'IDR',
                'date' => now(),
            ]);
        } else {
            Todo::create([
                'title' => $this->addTodoTitle,
                'description' => $this->addTodoDescription,
                'user_id' => $this->auth->id,
                'is_finished' => false,
            ]);
        }

        // Reset the form
        $this->reset(['addTodoTitle', 'addTodoDescription']);

        // Tutup modal
        $this->dispatch('closeModal', id: 'addTodoModal');
    }

    // Edit Todo
    public $editTodoId;
    public $editTodoTitle;
    public $editTodoIsFinished;
    public $editTodoDescription;

    public function prepareEditTodo($id)
    {
        if (Schema::hasTable('transactions')) {
            $item = Transaction::where('id', $id)->first();
        } else {
            $item = Todo::where('id', $id)->first();
        }

        if (!$item) {
            return;
        }

        $this->editTodoId = $item->id;
        $this->editTodoTitle = $item->title;
        $this->editTodoIsFinished = $item->is_finished ? '1' : '0';
        $this->editTodoDescription = $item->description;

        $this->dispatch('showModal', id: 'editTodoModal');
    }

    public function editTodo()
    {
        $this->validate([
            'editTodoTitle' => 'required|string|max:255',
            'editTodoIsFinished' => 'required|boolean',
            'editTodoDescription' => 'required|string',
        ]);

        if (Schema::hasTable('transactions')) {
            $item = Transaction::where('id', $this->editTodoId)->first();
        } else {
            $item = Todo::where('id', $this->editTodoId)->first();
        }

        if (!$item) {
            $this->addError('editTodoTitle', 'Data transaksi tidak tersedia.');
            return;
        }

        $item->title = $this->editTodoTitle;
        $item->is_finished = $this->editTodoIsFinished;
        $item->description = $this->editTodoDescription;
        $item->save();

        $this->reset(['editTodoId', 'editTodoTitle', 'editTodoDescription', 'editTodoIsFinished']);
        $this->dispatch('closeModal', id: 'editTodoModal');
    }

    // Delete Todo
    public $deleteTodoId;
    public $deleteTodoTitle;
    public $deleteTodoConfirmTitle;

    public function prepareDeleteTodo($id)
    {
        if (Schema::hasTable('transactions')) {
            $item = Transaction::where('id', $id)->first();
        } else {
            $item = Todo::where('id', $id)->first();
        }

        if (!$item) {
            return;
        }

        $this->deleteTodoId = $item->id;
        $this->deleteTodoTitle = $item->title;
        $this->dispatch('showModal', id: 'deleteTodoModal');
    }

    public function deleteTodo()
    {
        if ($this->deleteTodoConfirmTitle !== $this->deleteTodoTitle) {
            $this->addError('deleteTodoConfirmTitle', 'Judul konfirmasi tidak sesuai dengan judul transaksi yang akan dihapus.');
            return;
        }

        if (Schema::hasTable('transactions')) {
            Transaction::destroy($this->deleteTodoId);
        } else {
            Todo::destroy($this->deleteTodoId);
        }
        $this->reset(['deleteTodoId', 'deleteTodoTitle', 'deleteTodoConfirmTitle']);
        $this->dispatch('closeModal', id: 'deleteTodoModal');
    }
}
