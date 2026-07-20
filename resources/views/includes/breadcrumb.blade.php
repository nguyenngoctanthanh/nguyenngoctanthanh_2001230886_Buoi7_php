<div style="margin-bottom:20px;">

    <a href="{{ route('articles.index') }}">
        Trang chủ
    </a>

    >

    @if(request()->routeIs('articles.index'))

        Danh sách bài viết

    @elseif(request()->routeIs('articles.create'))

        Thêm bài viết

    @elseif(request()->routeIs('articles.edit'))

        Sửa bài viết

    @endif

</div>