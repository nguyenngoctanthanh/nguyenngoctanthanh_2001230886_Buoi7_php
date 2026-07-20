@extends('layouts.app')

@section('title','Tạo bài viết')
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

<h2>Tạo bài viết</h2>

<form action="{{ route('articles.store') }}" method="POST">

    @csrf

    <x-input
        name="title"
        label="Tiêu đề"
    />

    <label>Nội dung</label>

    <textarea
        name="body"
        rows="6">{{ old('body') }}</textarea>

    @error('body')
        <div style="color:red">
            {{ $message }}
        </div>
    @enderror

    <br>

    <x-button type="primary">
        Lưu bài viết
    </x-button>

</form>

@endsection