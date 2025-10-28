@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <style>
        .login-container {
            background: rgba(30, 30, 46, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .login-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            text-align: center;
            color: #b0b0b0;
            margin-bottom: 2rem;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding: 0.875rem;
            border-radius: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .form-label {
            color: #e0e0e0;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: #ffffff;
            padding: 0.875rem;
            border-radius: 10px;
            width: 100%;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.5);
        }

        .remember-me {
            display: flex;
            align-items: center;
            color: #d0d0d0;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 0.5rem;
            cursor: pointer;
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #b0b0b0;
        }

        .register-link a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            margin: 0 auto 1.5rem;
        }

        .icon-wrapper i {
            color: #ffffff;
            font-size: 2.5rem;
        }
    </style>

    <div class="flex justify-center items-center min-h-screen px-4 py-8">
        <div class="w-full max-w-md login-container rounded-3xl p-8">
            <div class="icon-wrapper">
                <i class="fas fa-user-lock"></i>
            </div>

            <h2 class="login-title">Welcome Back</h2>
            <p class="login-subtitle">
        <i class="fas fa-hand-sparkles"></i> Sign in to continue to your dashboard
            </p>

            @if(session('error'))
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-input" placeholder="Enter your email" required autofocus>
                    @error('email')
                        <p class="text-red-400 text-sm mt-2">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-lock"></i>Password
                    </label>
                    <input type="password" name="password"
                        class="form-input" placeholder="Enter your password" required>
                    @error('password')
                        <p class="text-red-400 text-sm mt-2">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="remember-me">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">
                    Remember me for 30 days
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>  Sign In
                </button>
            </form>

            <div class="register-link">
                <i class="fas fa-user-plus me-1"></i>Don't have an account?
                <a href="{{ route('register') }}">Create one now</a>
            </div>
        </div>
    </div>
@endsection
