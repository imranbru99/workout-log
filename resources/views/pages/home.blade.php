@extends('layouts.app')

@section('title', 'Setlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Setlog</h1>
        <p>Setlog is one exercise, the sets, the load, and whether it was the main lift.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Sets</a>
        </div>
        <ul><li><strong>Exercise</strong> — stored on each Workout Log record.</li><li><strong>Sets</strong> — stored on each Workout Log record.</li><li><strong>Load</strong> — stored on each Workout Log record.</li><li><strong>Main lift</strong> — stored on each Workout Log record.</li><li><strong>Note</strong> — stored on each Workout Log record.</li></ul>
    </div>
</section>
@endsection
