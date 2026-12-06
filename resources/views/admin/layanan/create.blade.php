@extends('admin.layout')

@section('title', 'Tambah Layanan')
@section('heading', 'Tambah Layanan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.layanan._form', ['layanan' => null])
            </form>
        </div>
    </div>
@endsection
