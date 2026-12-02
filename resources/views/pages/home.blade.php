@extends('layouts.app')

@section('title', 'Bowlnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Bowlnote</h1>
        <p>Bowlnote logs a sound used for sitting, the instrument, the minutes, and whether the group asked for silence afterward.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Sound</a></div>
        <ul><li><strong>Piece</strong> — recorded on each sound row.</li><li><strong>Instrument</strong> — recorded on each sound row.</li><li><strong>Played</strong> — recorded on each sound row.</li><li><strong>Minutes</strong> — recorded on each sound row.</li><li><strong>Silence after</strong> — recorded on each sound row.</li><li><strong>Player</strong> — recorded on each sound row.</li><li><strong>Note</strong> — recorded on each sound row.</li></ul>
    </div>
</section>
@endsection
