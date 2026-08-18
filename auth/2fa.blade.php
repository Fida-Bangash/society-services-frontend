@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white fw-bold text-center py-3">
                     Multi-Factor Authentication (MFA)
                </div>
                <div class="card-body p-4 text-center">
                    <p class="text-muted">A 6-digit verification OTP code has been sent to your email/phone.</p>

                    @if($errors->has('two_factor_code'))
                        <div class="alert alert-danger">{{ $errors->first('two_factor_code') }}</div>
                    @endif

                    <form method="POST" action="{{ route('2fa.verify') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="two_factor_code" class="form-control form-control-lg text-center fw-bold fs-3" placeholder="123456" maxlength="6" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Verify & Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection