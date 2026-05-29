@extends('layouts.app')

@section('content')
    <h1>All Donuts</h1>

    @if ($products->count())
        <ul>
            @foreach ($products as $p)
                <li style="margin-bottom:12px;">
                    <strong>{{ $p->name }}</strong> — ₱{{ number_format($p->price, 2) }}
                    <br>
                    <small>{{ $p->description }}</small>
                    @if ($p->is_featured)
                        <span style="margin-left:8px;">⭐ Featured</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @else
        <p>No products available.</p>
    @endif
@endsection
