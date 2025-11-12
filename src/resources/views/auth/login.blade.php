@extends('layouts.minimal')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
@endsection

@section('content')

    <main class="main">
        <div class="form-container">
            <h1 class="form-title">ログイン</h1>


            <form action="{{ route('login') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label for="email">メールアドレス</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @if ($errors->has('email'))
                        <div class="error">{{ $errors->first('email') }}</div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password" required>
                    @if ($errors->has('password'))
                        <div class="error">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <button type="submit" class="btn-submit">ログイン</button>
                </form>

                @if(config('app.demo_mode', false))
                    <div class="divider-or">
                        <span>または</span>
                    </div>

                    {{-- デモログインセクション --}}
                    <div class="demo-login-section">
                        <h2 class="demo-login-title">デモアカウント</h2>
                        <a href="{{ route('demo.login') }}" class="btn-demo">
                            <i class="fas fa-user-check"></i>
                            <span>かんたんログイン</span>
                        </a>
                        <p class="demo-note">
                            ※ デモ用アカウントで自動ログインします<br>
                            メールアドレスやパスワードの入力は不要です
                        </p>
                    </div>
                @endif

            <p class="link-to-register"><a href="{{ route('register') }}">会員登録はこちら</a></p>
        </div>
    </main>
@endsection
