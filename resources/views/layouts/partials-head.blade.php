{{-- Shared <head> contents + window.JB bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Vagas — Recrutamento & Carreiras</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors jobs/react src/data + stores).
    window.JB = {
        stages: @json(\App\Support\JbData::stages()),
        jobs: @json(\App\Support\JbData::jobs()),
        companies: @json(\App\Support\JbData::companies()),
        candidates: @json(\App\Support\JbData::candidates()),
        applications: @json(\App\Support\JbData::applications()),
        series: @json(\App\Support\JbData::dashboardSeries()),
        avgTimeToHire: @json(\App\Support\JbData::avgTimeToHire()),
        user: @json(session('user')),
    };
</script>
@stack('head')
