@extends('admin.layout')

@section('title', 'Tambah Foto Galeri')
@section('heading', 'Tambah Foto Galeri')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.galeri._form', ['galeri' => null])
            </form>
        </div>
    </div>
@endsection
