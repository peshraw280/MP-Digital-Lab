@extends('layouts.admin') {{-- Make sure you have an admin layout --}}

@section('title', 'Edit Hero Section')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Edit Hero Section</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.hero.update') }}" method="POST">
        @csrf

        {{-- Subtitle --}}
        <div class="mb-3">
            <label for="subtitle" class="form-label">Subtitle</label>
            <input type="text" name="subtitle" id="subtitle" class="form-control" 
                   value="{{ old('subtitle', $hero->subtitle) }}" placeholder="Enter subtitle">
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4"
                      placeholder="Enter hero description">{{ old('description', $hero->description) }}</textarea>
        </div>

        {{-- Button One Text --}}
        <div class="mb-3">
            <label for="button_one_text" class="form-label">Button One Text</label>
            <input type="text" name="button_one_text" id="button_one_text" class="form-control"
                   value="{{ old('button_one_text', $hero->button_one_text) }}" placeholder="View Our Work">
        </div>

        {{-- Button One Link --}}
        <div class="mb-3">
            <label for="button_one_link" class="form-label">Button One Link</label>
            <input type="text" name="button_one_link" id="button_one_link" class="form-control"
                   value="{{ old('button_one_link', $hero->button_one_link) }}" placeholder="#portfolio or URL">
        </div>

        {{-- Button Two Text --}}
        <div class="mb-3">
            <label for="button_two_text" class="form-label">Button Two Text</label>
            <input type="text" name="button_two_text" id="button_two_text" class="form-control"
                   value="{{ old('button_two_text', $hero->button_two_text) }}" placeholder="Start a Project">
        </div>

        {{-- Button Two Link --}}
        <div class="mb-3">
            <label for="button_two_link" class="form-label">Button Two Link</label>
            <input type="text" name="button_two_link" id="button_two_link" class="form-control"
                   value="{{ old('button_two_link', $hero->button_two_link) }}" placeholder="#contact or URL">
        </div>

        <button type="submit" class="btn btn-primary">Update Hero Section</button>
    </form>
</div>
@endsection
