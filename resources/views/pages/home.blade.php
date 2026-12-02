@extends('layouts.app')

@section('title', 'Leavelog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Leavelog</h1>
        <p>Leavelog is a leave request: who, the type, the days, and whether it was approved.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Leave</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each Leave Tracker record.</li><li><strong>Type</strong> — stored on each Leave Tracker record.</li><li><strong>Days</strong> — stored on each Leave Tracker record.</li><li><strong>Approved</strong> — stored on each Leave Tracker record.</li></ul>
    </div>
</section>
@endsection
