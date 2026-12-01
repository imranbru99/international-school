@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Worldspanintl offers IB Readiness Diagnostic, International Math Coaching, Global Literature Block, Inquiry Lab Studio, International Learner Cohort, and Counselor Progress Review across Singapore, Jurong, Tampines, Woodlands and Islandwide.</p>
        <div class="grid-3">
            @foreach([
                ['ib-readiness-diagnostic','IB Readiness Diagnostic','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['international-math-coaching','International Math Coaching','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['global-literature-block','Global Literature Block','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
                ['inquiry-lab-studio','Inquiry Lab Studio','https://images.unsplash.com/photo-1517076153301-b8edb1433088?auto=format&fit=crop&w=1600&q=80'],
                ['international-learner-cohort','International Learner Cohort','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['counselor-progress-review','Counselor Progress Review','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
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
