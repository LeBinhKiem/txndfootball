@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.blog_categories.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.blog_categories.form", $dataForm)
@endsection
