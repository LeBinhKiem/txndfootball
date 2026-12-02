@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.info.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.info.form", $dataForm)
@endsection
