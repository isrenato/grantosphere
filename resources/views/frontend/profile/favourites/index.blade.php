@extends('frontend.layouts.app')
@section('title')
    <title>@lang('frontend.my_grants')</title>
@stop
@section('bodyClass')
    result
@stop

<div class="content">
    <div class="flex flex-column">
        <div class="flex flex-space-between flex-middle">
            <div class="flex flex-column">
                <h1>@lang('frontend.my_grants')</h1>
                <div class="my_grant_sort">
                    <a class="active" href="#">@lang('frontend.favourites')</a>
                    <a class="" href="#">@lang('frontend.archive')</a>
                </div>
            </div>

            <div class="sort">
                <form>
                    <select>
                        <option>@lang('frontend.by_view')</option>
                        <option>@lang('frontend.by_update')</option>
                        <option>@lang('frontend.by_title')</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="grant_content">
            @forelse($grants as $grant)
                <div class="single_grant">
                    <div class="g_img" style="background: url('{{ $grant->thumbnail }}') "></div>
                    <div class="g_info flex flex-column flex-space-between">
                        <div>
                            <a href="{{ route('frontend.grant.index', ['slug' => $grant->slug]) }}">{{ $grant->title }}</a>
                        </div>
                        <div class="flex flex-space-between">
                            <div class="g_category">
                                @foreach($grant->categories_grants as $category)
                                    <span class="{{ $category->icoclass->name }}"></span> {{ $category->title }}
                                @endforeach
                            </div>
                            <div class="g_time"><span class="icon-time"></span> {{ $grant->deadlineDate }}</div>
                        </div>
                    </div>
                </div>
            @empty
                @lang('frontend.not_found')
            @endforelse
        </div>
        <a href="{{ route('frontend.search.index') }}">
            <button><span class="icon-arrow-left"></span>@lang('frontend.to_search')</button>
        </a>
    </div>


</div>

@section('scripts')
    <script src="{{ asset('/assets/frontend/js/jquery.nicescroll.min.js') }}"></script>
@stop
