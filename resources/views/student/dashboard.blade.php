@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')

<div class="max-w-7xl mx-auto px-6 lg:px-10 py-8 space-y-8">

    @include('student.partials.stats')

    @include('student.partials.level')

    @include('student.partials.quick-actions')

    @include('student.partials.activity')

    @include('student.partials.leaderboard')

</div>

@endsection