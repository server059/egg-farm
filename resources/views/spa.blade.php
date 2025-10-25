@extends('layouts.app')
@section('content')
<div class="container">
    <h2>FarmEgg - SPA</h2>
    <div id="app-vue"></div>
</div>
@endsection
@push('scripts')
<script type="module" src="/resources/js/app.js"></script>
@endpush
