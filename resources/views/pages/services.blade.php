@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Admintrainforge offers Civil Service Skills Diagnostic, Quantitative Reasoning Coaching, Policy Literacy Block, ATI Campus Study Lab, Officer Training Cohort, and Faculty Progress Review across Hyderabad, Secunderabad, Gachibowli, HITEC City & Telangana.</p>
        <div class="grid-3">
            @foreach([
                ['civil-service-skills-diagnostic','Civil Service Skills Diagnostic','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-reasoning-coaching','Quantitative Reasoning Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['policy-literacy-block','Policy Literacy Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['ati-campus-study-lab','ATI Campus Study Lab','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['officer-training-cohort','Officer Training Cohort','https://images.unsplash.com/photo-1427507910887-958221ffee01?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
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
