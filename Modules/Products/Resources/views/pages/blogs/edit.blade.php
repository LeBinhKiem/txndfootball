@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.blog.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.blogs.form", $dataForm)
@endsection
