@extends('layouts.app')
@section('title', 'Profil Akun')

@section('content')
<h3 class="mb-3">Profil Akun</h3>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h5>Data Diri</h5>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PUT')
                @foreach ([['name','Nama lengkap'],['email','Email'],['phone','No. HP']] as [$f,$label])
                    <div class="mb-3">
                        <label class="form-label">{{ $label }}</label>
                        <input name="{{ $f }}" value="{{ old($f, $user->$f) }}" class="form-control @error($f) is-invalid @enderror">
                        @error($f) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h5>Ubah Password</h5>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Password lama</label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Password baru</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi password baru</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                <button class="btn btn-outline-primary">Ubah Password</button>
            </form>
        </div></div>
    </div>
</div>
@endsection