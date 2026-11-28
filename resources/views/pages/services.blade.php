@extends('layouts.app')
@section('title', 'Building Inspection Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aperture delivers pre-purchase, new construction, thermal imaging, sewer scope, radon screening coordination, and commercial property condition assessments across the Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['pre-purchase','Pre-Purchase Home Inspection','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
                ['new-construction','New Construction Phases','https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80'],
                ['thermal-imaging','Thermal Imaging Scan','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['sewer-scope','Sewer Scope Inspection','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80'],
                ['radon-screening','Radon Screening Coordination','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['commercial-pca','Commercial Property Condition','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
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
