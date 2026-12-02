@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Policetrainspan offers Recruit Fitness Skills Diagnostic, Tactical Math Coaching, Policy Procedure Block, FBI Academy Study Lab, Recruit Class Cohort, and Training Captain Review across Quantico, Stafford, Fredericksburg, Woodbridge & Northern VA.</p>
        <div class="grid-3">
            @foreach([
                ['recruit-fitness-skills-diagnostic','Recruit Fitness Skills Diagnostic','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['tactical-math-coaching','Tactical Math Coaching','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['policy-procedure-block','Policy Procedure Block','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['fbi-academy-study-lab','FBI Academy Study Lab','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['recruit-class-cohort','Recruit Class Cohort','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['training-captain-review','Training Captain Review','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
