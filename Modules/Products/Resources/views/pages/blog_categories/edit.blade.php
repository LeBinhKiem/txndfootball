@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.blog_categories.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.blog_categories.form", $dataForm)
@endsection
