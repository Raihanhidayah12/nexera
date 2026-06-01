@extends('layouts.public')

@section('title', 'NEXERA — Building the Next Era of Digital Experience')

@section('content')
    @if($settings->show_navbar)
        @include('components.navbar')
    @endif

    @if($settings->show_hero)
        @include('components.hero')
    @endif

    @if($settings->show_features)
        @include('components.features')
    @endif

    @if($settings->show_services)
        @include('components.services')
    @endif

    @if($settings->show_projects)
        @include('components.projects')
    @endif

    @if($settings->show_testimonials)
        @include('components.testimonials')
    @endif

    @if($settings->show_contact)
        @include('components.contact')
    @endif

    @if($settings->show_footer)
        @include('components.footer')
    @endif

    @if($settings->show_whatsapp)
        @include('components.whatsapp-button')
    @endif
@endsection
