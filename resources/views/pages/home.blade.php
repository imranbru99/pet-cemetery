@extends('layouts.app')

@section('title', 'Quietgrove Pet Cemetery')
@section('meta_description', 'Ground burial and memorial gardens for Connecticut companion animals — plot selection, markers, and perpetual care tracked with dignity from first visit to graveside.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Quietgrove<br>Pet Cemetery</h1>
        <p>Ground burial and memorial gardens for Connecticut companion animals — plot selection, markers, and perpetual care tracked with dignity from first visit to graveside.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a grounds visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore burial options</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Quietgrove offers ground burial, memorial garden niches, marker installation, perpetual care contracts, graveside ceremonies, and pre-need plot reservations across central Connecticut.</p>
        <div class="grid-3">
            @foreach([
                ['ground-burial','Ground Burial','Mapped plots with quiet graveside scheduling.','https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80'],
                ['memorial-garden','Memorial Garden','Urn niches with seasonal plantings.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['marker-install','Marker Installation','Stone and plaque orders with proof tracking.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Quietgrove</h2>
        <p class="lede">A Hartford-area cemetery that treats plot maps, marker timelines, and perpetual care as promises — not fine print.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Mapped plots</h3>
                <p>Families see section maps before they decide — no vague lawns.</p>
            </div>
            <div class="panel">
                <h3>Marker care</h3>
                <p>Stone and plaque orders stay on the same record as the burial.</p>
            </div>
            <div class="panel">
                <h3>ERP-run grounds</h3>
                <p>Appointments, inventory, and care contracts live in one quiet ops stack.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Quietgrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12</strong> Upcoming burials</div>
                    <div class="metric"><strong>$88k</strong> Pipeline</div>
                    <div class="metric"><strong>40</strong> Open plots</div>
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
