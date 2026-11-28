@extends('layouts.app')

@section('title', 'Aperture Home Inspect')
@section('meta_description', 'Licensed Seattle building inspections — pre-purchase, new construction, thermal imaging, sewer scope, and commercial PCA by Aperture Home Inspect.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Aperture<br>Home Inspect</h1>
        <p>Clear, photo-backed building inspections for Puget Sound buyers, sellers, and builders — so decisions rest on evidence, not guesswork.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule inspection</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View inspection services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Inspection services</h2>
        <p class="lede">From pre-purchase walkthroughs to thermal scans and sewer scopes — packages sized for homes, condos, and light commercial.</p>
        <div class="grid-3">
            @foreach([
                ['pre-purchase','Pre-Purchase Home Inspection','Full-system inspections with photo reports for buyers navigating Seattle closings.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['new-construction','New Construction Phases','Pre-drywall, pre-stucco, and final walkthroughs for custom and speculative builds.','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['thermal-imaging','Thermal Imaging Scan','Infrared scans for moisture clues, insulation gaps, and electrical hot spots.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Aperture</h2>
        <p class="lede">Inspectors who treat systems thinking, photo documentation, and plain-language summaries as one deliverable.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Systems-first walkthroughs</h3>
                <p>We inspect structure, envelope, electrical, plumbing, and HVAC as one story — not a checklist dump — so buyers understand risk priority.</p>
            </div>
            <div class="panel">
                <h3>Photo-backed clarity</h3>
                <p>Every material finding ships with images, location notes, and recommended next steps agents and lenders can forward.</p>
            </div>
            <div class="panel">
                <h3>ERP-run field ops</h3>
                <p>Jobs, tool kits, invoices, and appointments live in one stack so coordinators hit promised report windows.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Aperture ERP used to schedule inspections, track tools, and close job invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Active jobs</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>98%</strong> On-time reports</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-size:1.4rem">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Inspection jobs & scheduling</li>
                    <li>Tool & sensor inventory</li>
                    <li>Invoices & client payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the field notebook</h2>
        <p class="lede">Practical notes for Seattle buyers, agents, and property managers.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
