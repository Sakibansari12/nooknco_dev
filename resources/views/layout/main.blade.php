<!DOCTYPE html>

<html lang="en">

    <head>
        @include('layout.head')
    <script> </script>
<style>
.tag-item.active {
    background-color: #d2e9d4 !important; 
    color: #48644B !important; 
}
</style>
</head>
@php
   $pagename = Route::currentRouteName();
@endphp
    <body data-scroll-id="top" class=" @if ($pagename === 'index') home-page @elseif ($pagename === 'see-all-property') inner-page header-page @elseif ($pagename === 'property-detail') inner-page @elseif ($pagename === 'booking-confirmation') header-hide header-page @else inner-page header-page @endif">
    <div class="wrapper clearfix">
        <main class="main clearfix">
            <div class="header-wrapper">
                @include('layout.header')
            </div>
             @yield('content')
            @include('layout.footer')
        </main>
    </div>
