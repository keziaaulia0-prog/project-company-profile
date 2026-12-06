@extends('admin.layout')

@section('title', 'Edit Layanan')
@section('heading', 'Edit Layanan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.layanan.update', $layanan) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.layanan._form')
            </form>
        </div>
    </div>
@endsection
