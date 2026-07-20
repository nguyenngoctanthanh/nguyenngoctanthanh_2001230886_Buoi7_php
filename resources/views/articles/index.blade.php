@extends('layouts.app')

@section('title','Danh sách bài viết')
@include('includes.breadcrumb')

@section('content')

<h2>Danh sách bài viết</h2>

<table>

<tr>

<th>ID</th>

<th>Tiêu đề</th>

<th>Hành động</th>

</tr>

@foreach($articles as $article)

<tr>

<td>{{ $article['id'] }}</td>

<td>{{ $article['title'] }}</td>

<td>

<a href="{{ route('articles.show',$article['id']) }}">
Xem
</a>

|

<a href="{{ route('articles.edit',$article['id']) }}">
Sửa
</a>

|

<form action="{{ route('articles.destroy',$article['id']) }}"
method="POST"
style="display:inline">

@csrf

@method('DELETE')

<button onclick="return confirm('Bạn có chắc?')">
Xóa
</button>

</form>

</td>

</tr>

@endforeach

</table>

@push('scripts')

<script>

console.log("Article index");

</script>

@endpush

@endsection