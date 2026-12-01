@extends('layouts.app')

@section('title', 'Worldspanintl International School')
@section('meta_description', 'Worldspanintl International School unifies research intake, STEM coaching, lab mentorship, and faculty reviews on one ERP — so cohort notes and stipend lines stop living in separate inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Worldspanintl<br>International School</h1>
        <p>Worldspanintl International School unifies research intake, STEM coaching, lab mentorship, and faculty reviews on one ERP — so cohort notes and stipend lines stop living in separate inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a research intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse international school programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Worldspanintl offers IB Readiness Diagnostic, International Math Coaching, Global Literature Block, Inquiry Lab Studio, International Learner Cohort, and Counselor Progress Review across Singapore, Jurong, Tampines, Woodlands and Islandwide.</p>
        <div class="grid-3">
            @foreach([
                ['ib-readiness-diagnostic','IB Readiness Diagnostic','Baselines that shape the plan.','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['international-math-coaching','International Math Coaching','Gap-focused grade-band coaching.','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['global-literature-block','Inquiry Lab Studio','After-school focus with notes.','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Woodlands and Islandwide research teams choose Worldspanintl</h2>
        <p class="lede">A international school that treats diagnostics, weekly sessions, and teacher notes as one plan — not a stack of worksheets.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Skills-first research intake</h3>
                <p>We map gaps before staffing mentor hours so cohort work hits defendable milestones.</p>
            </div>
            <div class="panel">
                <h3>Notes PIs can audit</h3>
                <p>Session summaries stay on the cohort record for PIs and research ops.</p>
            </div>
            <div class="panel">
                <h3>ERP-run cohort caseloads</h3>
                <p>Appointments, stipends, and invoices stay synchronized for front desk and mentors.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Worldspanintl ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Active cohorts</div>
                    <div class="metric"><strong>$186k</strong> Grant pipeline</div>
                    <div class="metric"><strong>18</strong> Mentor slots open</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
