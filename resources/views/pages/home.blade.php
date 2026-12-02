@extends('layouts.app')

@section('title', 'Calcnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Calcnote</h1>
        <p>Calcnote saves a calculation you do not want to lose, the expression, and the result.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Calc</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each Calculator Advanced record.</li><li><strong>Expression</strong> — stored on each Calculator Advanced record.</li><li><strong>Result</strong> — stored on each Calculator Advanced record.</li><li><strong>Note</strong> — stored on each Calculator Advanced record.</li></ul>
    </div>
</section>
@endsection
