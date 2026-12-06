@extends('admin.layout')

@section('title', 'Edit Berita')
@section('heading', 'Edit Berita')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.artikel.update', $artikel) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.artikel._form')
            </form>
        </div>
    </div>
@endsection
