@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 400px; margin-top: 100px;">
    <h3 class="text-center mb-4">Masuk sebagai Admin</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.verify') }}">
        @csrf
        <div class="mb-3">
            <label for="admin_code" class="form-label">Masukkan Kode Admin</label>
            <input type="password" class="form-control" id="admin_code" name="admin_code" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ route('login') }}">Kembali ke Login</a>
    </div>
</div>
@endsection
