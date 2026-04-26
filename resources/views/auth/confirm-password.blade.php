@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h3 class="text-center mb-3">パスワード確認</h3>

            <p class="text-muted small mb-4">
                {{ __('こちらは安全なエリアです。続行する前にパスワードを入力してください。') }}
            </p>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div class="form-group mb-3">
                    <label for="password" class="form-label text-md-left fw-bold">パスワード</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm">
                        {{ __('確認') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
