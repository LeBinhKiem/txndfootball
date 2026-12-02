@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.categories.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.categories.form", $dataForm)
@endsection
