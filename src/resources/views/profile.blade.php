@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}" />
@endsection

@section('content')
<div class="profile-container">
    <h2>プロフィール設定</h2>
    <form action="{{ $isEdit ? route('mypage.update') : route('mypage.store') }}" method="POST" enctype="multipart/form-data" class="profile-form">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="profile-image">
            <img id="profile-preview" class="profile-preview" src="{{ optional($user->profile)->img_url ? asset('storage/' . $user->profile->img_url) : asset('images/default-placeholder.png') }}" alt="プロフィール画像">
            @if(!config('app.demo_mode'))
                <label for="profile_image" class="file-label">
                    画像を選択する
                    <input type="file" name="profile_image" id="profile_image" accept=".jpeg,.jpg,.png">
                </label>
            @else
                <p class="demo-notice">※体験版ではプロフィール画像の<br>アップロードは利用できません</p>
            @endif
        </div>


        <div class="form-group">
            <label for="name">ユーザー名</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">
            @error('name')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="postcode">郵便番号</label>
            <input type="text" id="postcode" name="postcode" value="{{ old('postcode', optional($user->profile)->postcode) }}">
            @error('postcode')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">住所</label>
            <input type="text" name="address" value="{{ old('address', optional($user->profile)->address) }}">
            @error('address')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="building">建物名</label>
            <input type="text" name="building" value="{{ old('building', optional($user->profile)->building) }}">
            @error('building')
            <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-submit">更新する</button>
    </form>
</div>

@if(!config('app.demo_mode'))
<script>
    document.getElementById('profile_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const preview = document.getElementById('profile-preview');
            if (preview) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        }
    });
</script>
@endif

@endsection