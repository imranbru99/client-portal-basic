@extends('layouts.app')

@section('title', 'Clientgate')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Clientgate</h1>
        <p>Clientgate records what a client can see: the item, shared or not, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Portal</a>
        </div>
        <ul><li><strong>Client</strong> — stored on each Client Portal Basic record.</li><li><strong>Item</strong> — stored on each Client Portal Basic record.</li><li><strong>Shared</strong> — stored on each Client Portal Basic record.</li><li><strong>Shared</strong> — stored on each Client Portal Basic record.</li></ul>
    </div>
</section>
@endsection
