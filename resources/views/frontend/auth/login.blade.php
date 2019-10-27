@extends('frontend.layouts.app')
@section('bodyClass')
    m_auth
@stop
@section('title')
    <title>@lang('frontend.login')</title>
@stop
<div class="content">
    <img class="icon" src={{ "assets/img/icon.png" }}>

    {{ Form::open(['url' => route('frontend.auth'), 'method' => 'POST', 'autocomplete' => 'off']) }}
        {{ Form::email('email', old('email'), ["placeholder" => __('frontend.empty_email')])}}
        {{ Form::password('password', null, ["placeholder" => __('frontend.empty_pass')])}}
        <button type="submit">@lang('frontend.login')</button>
    {{ Form::close() }}

    <a href="#" class="forgot">@lang('frontend.empty_pass')</a>

</div>
