@extends('layouts.app')

@section('title', 'Outflow')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Outflow</h1>
        <p>Outflow logs a personal expense with a payee, a category, and whether it was cash.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Expenses</a>
        </div>
        <ul><li><strong>Payee</strong> — stored on each Expense Manager record.</li><li><strong>Amount</strong> — stored on each Expense Manager record.</li><li><strong>Category</strong> — stored on each Expense Manager record.</li><li><strong>Cash</strong> — stored on each Expense Manager record.</li><li><strong>Note</strong> — stored on each Expense Manager record.</li></ul>
    </div>
</section>
@endsection
