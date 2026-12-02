@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Jewelwell offers Jewelry Design Skills Diagnostic, Gem Proportion Math Coaching, Hallmark Literacy Block, Meir Bench Lab, Bench Jeweler Cohort, and Master Goldsmith Progress Review across Antwerp, Diamond District, Het Zuid, Eilandje & Flemish Region.</p>
        <div class="grid-3">
            @foreach([
                ['jewelry-design-skills-diagnostic','Jewelry Design Skills Diagnostic','https://images.unsplash.com/photo-1617038301342-bfa2c211fbc6?auto=format&fit=crop&w=1600&q=80'],
                ['gem-proportion-math-coaching','Gem Proportion Math Coaching','https://images.unsplash.com/photo-1515562141204-7ce0a7d9f528?auto=format&fit=crop&w=1600&q=80'],
                ['hallmark-literacy-block','Hallmark Literacy Block','https://images.unsplash.com/photo-1605100803263-75ef489b4a7b?auto=format&fit=crop&w=1600&q=80'],
                ['meir-bench-lab','Meir Bench Lab','https://images.unsplash.com/photo-1602170514735-1dd4249c4f99?auto=format&fit=crop&w=1600&q=80'],
                ['bench-jeweler-cohort','Bench Jeweler Cohort','https://images.unsplash.com/photo-1599643478518-a784e427dc75?auto=format&fit=crop&w=1600&q=80'],
                ['master-goldsmith-progress-review','Master Goldsmith Progress Review','https://images.unsplash.com/photo-1506630448386-4e03c08b5c76?auto=format&fit=crop&w=1600&q=80'],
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
