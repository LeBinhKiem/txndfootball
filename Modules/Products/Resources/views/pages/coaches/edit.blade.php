@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.coaches.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.coaches.form", $dataForm)
@endsection
