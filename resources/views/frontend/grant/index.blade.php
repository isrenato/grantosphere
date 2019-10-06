@extends('frontend.layouts.app')
@section('bodyClass')
    search
@stop
@section('title')
    <title>{{ $grant->title }}</title>
@stop
<div class="content">
 {{ dd($grant) }}
</div>
