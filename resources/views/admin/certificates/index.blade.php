@extends('layouts.admin')

@section('title','Verifikasi Sertifikat')

@section('content')

<div class="space-y-8">

    @include('admin.certificates._filter')

    @include('admin.certificates._card')

    @include('admin.certificates._modal')

</div>

@endsection