@extends('admin.layout')

@section('title', 'Edit Foto Galeri')
@section('heading', 'Edit Foto Galeri')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.galeri._form')
            </form>
        </div>
    </div>
@endsection
