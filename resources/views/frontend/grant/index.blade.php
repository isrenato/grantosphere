@extends('frontend.layouts.app')
@section('title')
    <title>{{ $grant->title }}</title>
@stop

@section('bodyClass')
    grant
@stop
<div class="content ">

    <h1>@lang('frontend.grant_title')</h1>


    <div class="grant_content">
        <div class="right_content">
            <div class="flex flex-column">
                <div class="img_grant" style="background-image: url(' {{ $grant->thumbnail }} "></div>
                <div>
                    <span>550 000 грн</span>
                </div>
                <div class="flex flex-space-between ">
                    <div class="g_category">@foreach($grant->categories_grants as $category)
                            <span class="icon-dollar"></span> {{ $category->title }}
                        @endforeach</div>
                    <div class="g_time"><span class="icon-time"></span> {{ $grant->deadlineDate }}</div>
                </div>
                <div class="partner_logo">
                    <img src="http://localhost/scope/img/partner_icon.png">
                </div>
            </div>

        </div>
        <div class="left_content">
            <h2>{{ $grant->title }}</h2>
            <div class="info_grant">
                {{ $grant->description }}

            </div>
        </div>
    </div>
    <div class="btn_grant">

        <button class="back_result" onclick="location.href='{{ route('frontend.search.index') }}';"><span
                    class="icon-arrow-left"></span> @lang('frontend.to_search')</button>


        <div class="btn_favorite">

                <button class="like"><span class="icon-star-empty"></span>ДОДАТИ В ОБРАНЕ</button>

                <button class="submite">ПОДАТИ ЗАЯКУ</button>

        </div>

    </div>

</div>

@section('scripts')
    <script src="{{ asset('/assets/frontend/js/custom_scroll.js') }}"></script>
    <script>
        $('.info_grant').customScroll({
            prefix: 'custom-scroll_',

            /* vertical */
            barMinHeight: 10,
            offsetTop: 0,
            offsetBottom: 0,
            /* will be added to offsetBottom in case of horizontal scroll */
            trackWidth: 100,

            /* horizontal */
            barMinWidth: 10,
            offsetLeft: 0,
            offsetRight: 0,
            /* will be added to offsetRight in case of vertical scroll */
            trackHeight: 10,

            /* each bar will have custom-scroll_bar-x or y class */
            barHtml: '<div />',
            trackHtml:'<div />',

            /* both vertical or horizontal bar can be disabled */
            vertical: true,
            horizontal: false
        });
    </script>
@stop