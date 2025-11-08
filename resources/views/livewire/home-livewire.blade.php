
<div class="mt-3">
    <div class="card">
        <div class="card-header d-flex">
            <div class="flex-fill">
                <h3>Hay, {{ $auth->name }}</h3>
            </div>
            <div>
                <a href="{{ route('auth.logout') }}" class="btn btn-warning">Keluar</a>
            </div>
        </div>
        <div class="card-body">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Pemasukan</h5>
                            <h3 class="mb-0">Rp {{ number_format($totalIncome, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Pengeluaran</h5>
                            <h3 class="mb-0">Rp {{ number_format($totalExpense, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card {{ $balance >= 0 ? 'bg-primary' : 'bg-warning' }} text-white">
                        <div class="card-body">
                            <h5 class="card-title">Saldo</h5>
                            <h3 class="mb-0">Rp {{ number_format($balance, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex mb-2">
                <div class="flex-fill">
                    <h3>Daftar Transaksi</h3>
                </div>
                <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTodoModal">
                        Tambah Transaksi
                    </button>
                </div>
            </div>
            <table class="table table-striped">
                <tr class="table-light">
                    <th>No</th>
                    <th>Judul</th>
                    <th>Dibuat pada</th>
                    <th>Diubah pada</th>
                    <th>Status</th>
                    <th>Image</th>
                    <th>Tindakan</th>
                </tr>
                @foreach ($todos as $key => $todo)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            {{ $todo->title }}
                            <div class="small text-muted">Rp {{ number_format($todo->amount, 0, ',', '.') }}</div>
                        </td>
                        <td>{{ date('d F Y, H:i', strtotime($todo->created_at)) }}</td>
                        <td>{{ date('d F Y, H:i', strtotime($todo->updated_at)) }}</td>
                        <td>
                            <span class="badge bg-{{ $todo->type === 'income' ? 'success' : 'danger' }}">
                                {{ $todo->type_text }}
                            </span>
                            @if ($todo->is_finished)
                                <span class="badge bg-info">Selesai</span>
                            @endif
                        </td>
                        <td>
                            @if($todo->receipt)
                                <img src="{{ asset('storage/' . $todo->receipt) }}" 
                                     alt="Receipt" 
                                     class="img-thumbnail"
                                     style="max-height: 50px; width: auto; cursor: pointer"
                                     onclick="window.open('{{ asset('storage/' . $todo->receipt) }}', '_blank')"
                                     title="Klik untuk melihat gambar lebih besar">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('app.transactions.detail', ['transaction_id' => $todo->id]) }}"
                                class="btn btn-sm btn-info">
                                Detail
                            </a>
                            <button wire:click="prepareEditTodo({{ $todo->id }})" class="btn btn-sm btn-warning">
                                Edit
                            </button>
                            <button wire:click="prepareDeleteTodo({{ $todo->id }})" class="btn btn-sm btn-danger">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
                @if (sizeof($todos) === 0)
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data transaksi yang tersedia.</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>

    {{-- Modals --}}
    @include('components.modals.transactions.add')
    @include('components.modals.transactions.edit')
    @include('components.modals.transactions.delete')
</div>