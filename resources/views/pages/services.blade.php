@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Farlink offers distance admissions, mailed study modules, regional study centers, proctored exams, distance advising, and workforce pathways across Denver, Aurora, Boulder, Lakewood & the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['distance-admissions','Distance Admissions','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['mailed-study-modules','Mailed Study Modules','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['regional-study-centers','Regional Study Centers','https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80'],
                ['proctored-exams','Proctored Exams','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['distance-advising','Distance Advising','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['workforce-pathways','Workforce Pathways','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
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
