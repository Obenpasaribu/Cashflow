@extends('layouts.app')
@section('content')
    {{-- Legacy route/view kept for compatibility; render the transaction-detail component which supports both route params --}}
    @livewire('transaction-detail-livewire')
@endsection