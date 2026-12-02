@extends('layouts.app')

@section('title', 'Quota')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Nairobi</p>
        <h1>Quota</h1>
        <p>Quota sets a month target, what is in, and the gap you still have to close.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Quota</a>
        </div>
        <ul><li><strong>Month</strong> — stored on each Sales Goals record.</li><li><strong>Target</strong> — stored on each Sales Goals record.</li><li><strong>In hand</strong> — stored on each Sales Goals record.</li><li><strong>Gap</strong> — stored on each Sales Goals record.</li></ul>
    </div>
</section>
@endsection
