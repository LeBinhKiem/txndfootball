@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.products.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.products.form", $dataForm)
@endsection
