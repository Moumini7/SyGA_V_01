@extends('adminlte::page')

{{-- Extend and customize the browser title --}}
@section('title')
    {{ config('adminlte.title') }}
    @hasSection('subtitle') | @yield('subtitle') @endif
@stop

{{-- Extend and customize the page content header --}}
@section('content_header')
    @hasSection('content_header_title')
        <h1 class="text-muted">
            @yield('content_header_title')

            @hasSection('content_header_subtitle')
                <small class="text-dark">
                    <i class="fas fa-xs fa-angle-right text-muted"></i>
                    @yield('content_header_subtitle')
                </small>
            @endif
        </h1>
    @endif
@stop

{{-- Main content section --}}
@section('content')
    @yield('content_body')
    {{ $slot }}
@stop

{{-- Common footer --}}
@section('footer')
    <div class="float-right">
        Version: {{ config('app.version', '1.0.0 | wansa corporate') }}
    </div>

    <strong>
        <a href="{{ config('app.company_url', '#') }}">
            {{ config('app.company_name', 'Association Burkinabè de Fundraising') }}
        </a>
    </strong>
@stop

{{-- CSS customizations + Livewire styles --}}
@push('css')
    @livewireStyles
    <style type="text/css">
        {{-- AdminLTE customizations --}}
        /*
        .card-header {
            border-bottom: none;
        }
        .card-title {
            font-weight: 600;
        }
        */
    </style>
@endpush

{{-- Javascript + Livewire scripts --}}
@push('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @livewireScripts

    <script>
        $(document).ready(function() {
            // Add your common script logic here...
        });
    </script>
@endpush

