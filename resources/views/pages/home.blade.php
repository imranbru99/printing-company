@extends('layouts.app')

@section('title', 'Presslane Studio Print')
@section('meta_description', 'Austin commercial printing with soft-proof approvals, press-sheet checks, and ERP-tracked paper lots — so brands get color-true runs, not surprise reprints.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Presslane<br>Studio Print</h1>
        <p>Austin commercial printing with soft-proof approvals, press-sheet checks, and ERP-tracked paper lots — so brands get color-true runs, not surprise reprints.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a print quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse press services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Presslane offers digital short runs, offset campaigns, large-format, packaging print, bindery, and rush reprints across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['digital-short-run','Digital Short Run','Soft-proofed quick color.','https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1600&q=80'],
                ['offset-campaign','Offset Campaign','Plate sets with density checks.','https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1600&q=80'],
                ['packaging-print','Packaging Print','Dielines on the job ticket.','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin brands choose Presslane</h2>
        <p class="lede">A print shop that treats proofs, paper lots, and delivery windows as one job ticket — not sticky notes on a guillotine.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Proof-locked runs</h3>
                <p>Soft proofs and press checks close before sheets fly.</p>
            </div>
            <div class="panel">
                <h3>Paper lot truth</h3>
                <p>Stock grades and ink sets stay inventory-visible.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tickets</h3>
                <p>Estimates, press slots, and invoices share one job file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Presslane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>27</strong> Open jobs</div>
                    <div class="metric"><strong>$76k</strong> Pipeline</div>
                    <div class="metric"><strong>210</strong> Paper lots</div>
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
