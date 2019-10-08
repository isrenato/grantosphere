<ul id="main-menu" class="main-menu">
    <li>
        <a href="{{ route('backend.grants.index') }}">
            <i class="fa-book"></i>
            <span class="title">@lang('backend.grants')</span>
        </a>
    </li>
    <li>
        <a href="#">
            <i class="fa-paragraph"></i>
            <span class="title">@lang('backend.categories')</span>
        </a>
        <ul>
            <li>
                <a href="{{ route('backend.categories.index') }}">
                    <i class="fa-paragraph"></i>
                    <span class="title">@lang('backend.categories')</span>
                </a>
            </li>
            <li>
                <a href="{{ route('backend.icons.index') }}">
                    <i class="fa-html5"></i>
                    <span class="title">@lang('backend.icoclasses')</span>
                </a>
            </li>
        </ul>
    </li>
    <li>
        <a href="{{ route('backend.donors.index') }}">
            <i class="fa-anchor"></i>
            <span class="title">@lang('backend.donors')</span>
        </a>
    </li>
</ul>
