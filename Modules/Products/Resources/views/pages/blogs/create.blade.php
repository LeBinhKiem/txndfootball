@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.blog.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.blogs.form", $dataForm)
@endsection
@section('script')
@endsection
