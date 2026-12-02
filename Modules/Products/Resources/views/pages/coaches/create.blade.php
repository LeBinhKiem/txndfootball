@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.coaches.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.coaches.form", $dataForm)
@endsection
