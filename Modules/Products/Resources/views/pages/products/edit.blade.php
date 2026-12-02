@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.products.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.products.form", $dataForm)
@endsection
