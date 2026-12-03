@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0"><div class="card-body p-4">
            <h4 class="text-center mb-4">Buat Akun Baru</h4>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                @foreach ([['name','Nama lengkap','text'],['email','Email','email'],['phone','No. HP','text']] as [$f,$label,$type])
                    <div class="mb-3">
                        <label class="form-label">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $f }}" value="{{ old($f) }}"
                               class="form-control @error($f) is-invalid @enderror" required>
                        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror" required>{{ old('address') }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-primary w-100">Daftar</button>
            </form>
            <p class="text-center mt-3 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div></div>
    </div>
</div>
@endsection
