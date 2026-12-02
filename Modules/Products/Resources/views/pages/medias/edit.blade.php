@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.medias.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.medias.form", $dataForm)
@endsection
