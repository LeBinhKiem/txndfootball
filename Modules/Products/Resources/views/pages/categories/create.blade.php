@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.categories.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.categories.form", $dataForm)
@endsection
