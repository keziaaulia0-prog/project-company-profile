@extends('admin.layout')

@section('title', 'Tambah Berita')
@section('heading', 'Tambah Berita')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.artikel._form', ['artikel' => null])
            </form>
        </div>
    </div>
@endsection
