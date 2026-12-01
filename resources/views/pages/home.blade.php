@extends('layouts.app')

@section('title', 'Farlink Distance University')
@section('meta_description', 'Farlink connects distance admissions, mailed module kits, regional study centers, proctored exam scheduling, advising desks, and workforce pathways on one ERP — so shipment tracking, tutor marks, and invoices stop living in separate spreadsheets.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Farlink<br>Distance University</h1>
        <p>Farlink connects distance admissions, mailed module kits, regional study centers, proctored exam scheduling, advising desks, and workforce pathways on one ERP — so shipment tracking, tutor marks, and invoices stop living in separate spreadsheets.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a distance admissions kit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Find a regional study center</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Farlink offers distance admissions, mailed study modules, regional study centers, proctored exams, distance advising, and workforce pathways across Denver, Aurora, Boulder, Lakewood & the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['distance-admissions','Distance Admissions','Starter kits with tracked delivery.','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['mailed-study-modules','Mailed Study Modules','Print packs with tutor marking.','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['regional-study-centers','Regional Study Centers','Drop-in tutorials on the Front Range.','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range learners choose Farlink</h2>
        <p class="lede">A distance university that treats admissions kits, mailed modules, regional centers, proctored exams, advising, and workforce pathways as one learner record — not six disconnected mailrooms.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions kits with tracked delivery</h3>
                <p>Module zero packets ship with ERP tracking codes learners see before first assignment.</p>
            </div>
            <div class="panel">
                <h3>Regional centers share one advising map</h3>
                <p>Center tutors and distance advisers read the same progress timeline.</p>
            </div>
            <div class="panel">
                <h3>Proctored exams on visible schedules</h3>
                <p>Exam windows, accommodations, and results post to one credential ledger.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Farlink ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>12,640</strong> Distance learners</div>
                    <div class="metric"><strong>$28.4M</strong> Module pipeline</div>
                    <div class="metric"><strong>480</strong> Kits in transit</div>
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
