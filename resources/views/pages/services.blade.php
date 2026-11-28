@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearverse offers certified document translation, website localization, interpreting coordination, technical manuals, marketing copy, and rush turnaround across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['certified-documents','Certified Documents','https://images.unsplash.com/photo-1456513080880-7d93aaa172bb?auto=format&fit=crop&w=1600&q=80'],
                ['website-localization','Website Localization','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['interpreting-desk','Interpreting Desk','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['technical-manuals','Technical Manuals','https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80'],
                ['marketing-copy','Marketing Copy','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['rush-turnaround','Rush Turnaround','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
