@extends('layouts.app')

@section('title', 'Profil Saya — PT. Puma Star Jaya')

@push('styles')
<style>
    .profile-page {
        min-height: calc(100vh - 180px);
        padding: 40px 20px 70px;
        background:
            radial-gradient(700px 380px at 12% 0%, rgba(13, 148, 136, .12), transparent 60%),
            radial-gradient(600px 320px at 100% 100%, rgba(245, 158, 11, .12), transparent 60%);
    }
    .profile-wrap { max-width: 680px; margin: 0 auto; }
    .profile-card {
        background: #fff;
        border: 1px solid #ebebeb;
        border-radius: 24px;
        padding: 32px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
    }
    .profile-head { display: flex; align-items: center; gap: 16px; margin-bottom: 26px; }
    .profile-avatar {
        width: 58px; height: 58px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #222222, #000000);
        color: #fff; font-size: 22px; font-weight: 800; flex-shrink: 0;
    }
    .profile-head h1 { font-family: 'Outfit', sans-serif; font-size: 23px; font-weight: 800; letter-spacing: -.02em; color: #222222; line-height: 1.2; }
    .profile-head p { margin-top: 4px; font-size: 13px; color: #717171; }

    .form-section { padding-top: 22px; margin-top: 22px; border-top: 1px solid #f0f0f0; }
    .form-section:first-of-type { padding-top: 0; margin-top: 0; border-top: none; }
    .form-section h2 { font-family: 'Outfit', sans-serif; font-size: 15px; font-weight: 800; color: #222222; margin-bottom: 4px; }
    .form-section .section-desc { font-size: 12.5px; color: #717171; margin-bottom: 16px; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 16px; }
    .field { margin-bottom: 16px; }
    .field.full { grid-column: 1 / -1; }
    .field label { display: block; font-size: 12.5px; font-weight: 700; color: #222222; margin-bottom: 6px; }
    .field input, .field textarea {
        width: 100%; border: 1px solid #dddddd; border-radius: 10px;
        padding: 11px 13px; font-family: inherit; font-size: 13.5px;
        color: #222222; background: #ffffff;
        transition: border-color .18s, box-shadow .18s;
    }
    .field input:disabled { background: #f7f7f7; color: #717171; cursor: not-allowed; }
    .field textarea { resize: vertical; min-height: 74px; }
    .field input:focus, .field textarea:focus {
        outline: none; border-color: #ff385c;
        box-shadow: 0 0 0 3px rgba(255, 56, 92, .14);
    }
    .field .error { margin-top: 5px; font-size: 12px; color: #c13515; font-weight: 600; }
    .field .hint { margin-top: 4px; font-size: 11.5px; color: #717171; }

    .form-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 8px; }
    .form-actions .btn { flex: 1 1 auto; justify-content: center; }

    @media (max-width: 560px) {
        .form-grid { grid-template-columns: 1fr; }
        .profile-card { padding: 24px 20px; }
        .form-actions .btn { flex: 1 1 100%; }
    }
</style>
@endpush

@section('content')
    <div class="profile-page">
        <div class="profile-wrap">
            <div class="profile-card">
                <div class="profile-head">
                    <div class="profile-avatar">{{ strtoupper(substr($user->nama, 0, 1)) }}</div>
                    <div>
                        <h1>Profil Saya</h1>
                        <p>Perbarui data diri dan keamanan akun Anda.</p>
                    </div>
                </div>

                <form action="{{ route('konsumen.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-section">
                        <h2>Data Diri</h2>
                        <p class="section-desc">Data ini digunakan untuk keperluan pemesanan dan komunikasi.</p>

                        <div class="form-grid">
                            <div class="field">
                                <label for="username">Username</label>
                                <input type="text" id="username" value="{{ $user->username }}" disabled>
                                <div class="hint">Username dipakai untuk login dan tidak dapat diubah.</div>
                            </div>

                            <div class="field">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" placeholder="Nama sesuai identitas" autofocus>
                                @error('nama') <div class="error">{{ $message }}</div> @enderror
                            </div>

                            <div class="field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="nama@email.com" autocomplete="email">
                                @error('email') <div class="error">{{ $message }}</div> @enderror
                            </div>

                            <div class="field">
                                <label for="no_hp">Nomor HP</label>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx">
                                @error('no_hp') <div class="error">{{ $message }}</div> @enderror
                            </div>

                            <div class="field full">
                                <label for="alamat">Alamat (opsional)</label>
                                <textarea id="alamat" name="alamat" placeholder="Alamat lengkap">{{ old('alamat', $user->alamat) }}</textarea>
                                @error('alamat') <div class="error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h2>Ganti Password</h2>
                        <p class="section-desc">Kosongkan kolom di bawah jika tidak ingin mengubah password.</p>

                        <div class="form-grid">
                            <div class="field full">
                                <label for="password_lama">Password Lama</label>
                                <input type="password" id="password_lama" name="password_lama" placeholder="Masukkan password saat ini" autocomplete="current-password">
                                @error('password_lama') <div class="error">{{ $message }}</div> @enderror
                            </div>

                            <div class="field">
                                <label for="password">Password Baru</label>
                                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" autocomplete="new-password">
                                @error('password') <div class="error">{{ $message }}</div> @enderror
                            </div>

                            <div class="field">
                                <label for="password_confirmation">Konfirmasi Password Baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline">Kembali ke Dashboard</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
