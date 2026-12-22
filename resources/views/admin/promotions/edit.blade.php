@extends('layouts.admin')
@section('title', 'Sửa mã khuyến mãi')
@section('page_title', 'Sửa mã khuyến mãi')
@section('content')
<form method="POST" action="{{ route('admin.promotions.update', $promotion) }}">@csrf @method('PUT')
    @include('admin.promotions.form', ['promotion' => $promotion])
</form>
@endsection
