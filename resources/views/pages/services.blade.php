@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Presslane offers digital short runs, offset campaigns, large-format, packaging print, bindery, and rush reprints across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['digital-short-run','Digital Short Run','https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1600&q=80'],
                ['offset-campaign','Offset Campaign','https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1600&q=80'],
                ['large-format','Large Format','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['packaging-print','Packaging Print','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['bindery-finish','Bindery Finish','https://images.unsplash.com/photo-1626785774573-4b7993143464?auto=format&fit=crop&w=1600&q=80'],
                ['rush-reprint','Rush Reprint','https://images.unsplash.com/photo-1503694978374-8a2fa686963a?auto=format&fit=crop&w=1600&q=80'],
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
