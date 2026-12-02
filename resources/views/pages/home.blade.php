@extends('layouts.app')

@section('title', 'Lateping')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Lateping</h1>
        <p>Lateping is a chase: the invoice, the days late, and whether you sent the note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Late pay</a>
        </div>
        <ul><li><strong>Invoice</strong> — stored on each Late Payment Reminder record.</li><li><strong>Days late</strong> — stored on each Late Payment Reminder record.</li><li><strong>Note sent</strong> — stored on each Late Payment Reminder record.</li><li><strong>Note</strong> — stored on each Late Payment Reminder record.</li></ul>
    </div>
</section>
@endsection
