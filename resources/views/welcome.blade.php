@extends('layouts.landing')

@section('title', 'Talent Hub University')

@section('content')
    @include('components.landing.navbar')
    @include('components.landing.hero')
    @include('components.landing.fitur')
    @include('components.landing.alur')
    @include('components.landing.poin')
    @include('components.landing.cta-banner')
    @include('components.landing.footer')
@endsection