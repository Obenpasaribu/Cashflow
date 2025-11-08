<?php

namespace App\Livewire;

use App\Models\Todo;
use App\Models\Transaction;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class TransactionDetailLivewire extends Component
{
    use WithFileUploads;

    public $todo;
    public $auth;

    public function mount()
    {
        $this->auth = Auth::user();

        $transaction_id = request()->route('transaction_id');
        if (Schema::hasTable('transactions')) {
            $target = Transaction::where('id', $transaction_id)->first();
        } else {
            $target = Todo::where('id', $transaction_id)->first();
        }

        if (!$target) {
            return redirect()->route('app.home');
        }

        $this->todo = $target;
    }

    public function render()
    {
        return view('livewire.transaction-detail-livewire');
    }

    // Ubah Cover Todo
    public $editCoverTodoFile;

    public function editCoverTodo()
    {
        $this->validate([
            'editCoverTodoFile' => 'required|image|max:2048',  // 2MB Max
        ]);

        if ($this->editCoverTodoFile) {
            // Hapus cover lama jika ada
            if ($this->todo->cover && Storage::disk('public')->exists($this->todo->cover)) {
                Storage::disk('public')->delete($this->todo->cover);
            }

            $userId = $this->auth->id;
            $dateNumber = now()->format('YmdHis');
            $extension = $this->editCoverTodoFile->getClientOriginalExtension();
            $filename = $userId . '_' . $dateNumber . '.' . $extension;
            $path = $this->editCoverTodoFile->storeAs('covers', $filename, 'public');
            // set via compatible attribute (Transaction maps cover -> receipt)
            $this->todo->cover = $path;
            $this->todo->save();
        }

        $this->reset(['editCoverTodoFile']);

        $this->dispatch('closeModal', id: 'editCoverTodoModal');
    }
}
