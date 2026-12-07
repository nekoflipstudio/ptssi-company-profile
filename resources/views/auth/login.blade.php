<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT SSI</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-wrap">
    <div class="login-box">
        <div class="logo"><img src="{{ asset('images/ssi.png') }}" alt="Logo PT SSI"></div>
        <h1>Login Administrator</h1>
        <p class="sub">PT Swadharma Sarana Informatika</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="{{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="admin@ssilink.co.id" autofocus>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Masukkan password">
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="back">&larr; Kembali ke website</a>
    </div>
</div>
</body>
</html>
