@extends('layouts.app')

@section('title', 'Showready Staging')
@section('meta_description', 'Twin Cities home staging with vacant installs, occupied refreshes, and photo-day styling — inventory pulls and destage trucks logged so listings stay camera-ready.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Showready<br>Staging</h1>
        <p>Twin Cities home staging with vacant installs, occupied refreshes, and photo-day styling — inventory pulls and destage trucks logged so listings stay camera-ready.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a staging walkthrough</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See staging packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Showready Staging delivers vacant home staging, occupied refreshes, photo-day styling, outdoor curb packages, inventory rental management, and destage coordination across the Twin Cities.</p>
        <div class="grid-3">
            @foreach([
                ['vacant-staging','Vacant Staging','Empty homes made listable.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['occupied-refresh','Occupied Refresh','Lived-in rooms camera-ready.','https://images.unsplash.com/photo-1600047509807-ba8f99d2cd00?auto=format&fit=crop&w=1600&q=80'],
                ['photo-day-styling','Photo-Day Styling','Fluff before the shoot.','https://images.unsplash.com/photo-1600573472550-8090b5e0745e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities listings choose Showready</h2>
        <p class="lede">A staging crew that treats warehouse inventory, install days, and destage invoices as one listing file — not a van full of maybe.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Inventory that photographs</h3>
                <p>SKU pulls match room plans so photo day is not a rearrange.</p>
            </div>
            <div class="panel">
                <h3>Occupied without upheaval</h3>
                <p>Refresh kits edit lived-in rooms without emptying lives.</p>
            </div>
            <div class="panel">
                <h3>Broker-visible ERP</h3>
                <p>Installs, rentals, and destage fees sit in Filament for listing reviews.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Showready ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Active stages</div>
                    <div class="metric"><strong>$168k</strong> Rental pipeline</div>
                    <div class="metric"><strong>11</strong> Installs week</div>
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
