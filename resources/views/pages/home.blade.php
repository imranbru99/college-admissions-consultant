@extends('layouts.app')

@section('title', 'Northquill Admissions')
@section('meta_description', 'Admissions consulting that treats applications like projects — list strategy, essay architecture, and deadline control for Greater Boston families.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Northquill<br>Admissions</h1>
        <p>Admissions consulting that treats applications like projects — list strategy, essay architecture, and deadline control for Greater Boston families.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View consulting packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Northquill offers college list strategy, essay coaching, application project management, interview prep, transfer advising, and early decision readiness reviews across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['college-list-strategy','College List Strategy','Honest reach/match/likely design.','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80'],
                ['essay-coaching','Essay Coaching','Student voice with strong structure.','https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1600&q=80'],
                ['application-project-management','Application Project Management','Deadlines with owners and done states.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Northquill</h2>
        <p class="lede">Admissions advising that is strategic and calm — honest list design, essay craft, and timelines that prevent November panic.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Honest list architecture</h3>
                <p>We balance reach, match, and likely with real fit — not prestige theater.</p>
            </div>
            <div class="panel">
                <h3>Essay as craft</h3>
                <p>Students own their voice; we coach structure, clarity, and revision loops.</p>
            </div>
            <div class="panel">
                <h3>ERP-run applications</h3>
                <p>Deadlines, packages, invoices, and coaching notes stay on one student record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Northquill ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Active seniors</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Essay clinics</div>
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
