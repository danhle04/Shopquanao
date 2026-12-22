@extends('layouts.admin')
@section('title', 'Tạo mã khuyến mãi')
@section('page_title', 'Tạo mã khuyến mãi')
@section('content')
<form method="POST" action="{{ route('admin.promotions.store') }}">@csrf
    @include('admin.promotions.form')
</form>
@endsection
