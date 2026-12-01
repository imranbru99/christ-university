@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Christforge offers Hosur Road Skills Diagnostic, Quantitative Methods Coaching, Thesis Review Block, Christ Campus Lab Studio, Graduate Bengaluru Cohort, and Faculty Progress Review across Bengaluru, Hosur Road, Koramangala, Whitefield & Karnataka Metro.</p>
        <div class="grid-3">
            @foreach([
                ['hosur-road-skills-diagnostic','Hosur Road Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['thesis-review-block','Thesis Review Block','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['christ-campus-lab-studio','Christ Campus Lab Studio','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-bengaluru-cohort','Graduate Bengaluru Cohort','https://images.unsplash.com/photo-1497366754035-f20096839501?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
