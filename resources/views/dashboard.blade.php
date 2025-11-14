@extends('app')

@section('content')
    <h2>Selamat Datang, {{Auth::user()->role}} {{Auth::user()->name}}</h2>
@endsection

@section('script')
    <script>
        const item = document.getElementById('sidebar-Dashboard');
        item.classList.add('active');
        item.href = '#';
    </script>
@endsection