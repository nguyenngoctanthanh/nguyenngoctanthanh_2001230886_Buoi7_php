@extends('layouts.app')

@section('title','Sửa bài viết')
@include('includes.breadcrumb')
@push('styles')
<style>
input,
textarea{
    width:100%;
    padding:8px;
    margin-bottom:10px;
    border:1px solid #ccc;
    border-radius:5px;
}
</style>
@endpush

@section('content')

<h2>Sửa bài viết</h2>

<form
action="{{ route('articles.update',$article['id']) }}"
method="POST">

    @csrf

    @method('PUT')

    <x-input
        name="title"
        label="Tiêu đề"
        :value="$article['title']"
    />

    <label>Nội dung</label>

    <textarea
        name="body"
        rows="6">{{ old('body',$article['body']) }}</textarea>

    @error('body')
        <div style="color:red">
            {{ $message }}
        </div>
    @enderror

    <br>

    <x-button type="danger">
        Cập nhật
    </x-button>

</form>

@endsection