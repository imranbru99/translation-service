@extends('layouts.app')

@section('title', 'Clearverse Translations')
@section('meta_description', 'Boston translation service for certified docs, website localization, and interpreting — word counts, glossaries, and delivery dates in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearverse<br>Translations</h1>
        <p>Boston translation service for certified docs, website localization, and interpreting — word counts, glossaries, and delivery dates in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View language services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearverse offers certified document translation, website localization, interpreting coordination, technical manuals, marketing copy, and rush turnaround across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['certified-documents','Certified Documents','Packets with certification notes.','https://images.unsplash.com/photo-1456513080880-7d93aaa172bb?auto=format&fit=crop&w=1600&q=80'],
                ['website-localization','Website Localization','Glossary-first UI and content.','https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80'],
                ['rush-turnaround','Rush Turnaround','Priority deliveries with clear ETAs.','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Boston teams trust Clearverse</h2>
        <p class="lede">A language desk that treats glossaries, QA, and delivery SLAs as one job — not email attachments named final_v7.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Glossary-first QA</h3>
                <p>Client terms lock before translators start the full pass.</p>
            </div>
            <div class="panel">
                <h3>Certified doc trackers</h3>
                <p>Notarized and certified packages keep custody notes on the job.</p>
            </div>
            <div class="panel">
                <h3>ERP delivery clocks</h3>
                <p>Word counts, linguists, and due dates stay visible to managers.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearverse ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>62</strong> Open jobs</div>
                    <div class="metric"><strong>$74k</strong> Pipeline</div>
                    <div class="metric"><strong>8</strong> Rush due</div>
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
