@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <style>
        .register-container {
            background: rgba(30, 30, 46, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .register-title {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        .register-subtitle {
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
            border-color: #f093fb;
            outline: none;
            box-shadow: 0 0 0 3px rgba(240, 147, 251, 0.2);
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

        .btn-register {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(245, 87, 108, 0.5);
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #b0b0b0;
        }

        .login-link a {
            color: #f093fb;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #f5576c;
            text-decoration: underline;
        }

        .icon-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 20px;
            margin: 0 auto 1.5rem;
        }

        .icon-wrapper i {
            color: #ffffff;
            font-size: 2.5rem;
        }

        .password-strength {
            font-size: 0.75rem;
            color: #b0b0b0;
            margin-top: 0.25rem;
        }
    </style>

    <div class="flex justify-center items-center min-h-screen px-4 py-8">
        <div class="w-full max-w-md register-container rounded-3xl p-8">
            <div class="icon-wrapper">
                <i class="fas fa-user-plus"></i>
            </div>

            <h2 class="register-title">Create Account</h2>
            <p class="register-subtitle">
                <i class="fas fa-rocket"></i> Join us and start your journey today
            </p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="form-label">
                        <i class="fas fa-user"></i>Full Name
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-input" placeholder="Enter your full name" required>
                    @error('name')
                        <p class="text-red-400 text-sm mt-2">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>Email Address
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-input" placeholder="Enter your email" required>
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
                        class="form-input" placeholder="Create a strong password" required>
                    <p class="password-strength">
                        <i class="fas fa-shield-alt me-1"></i>Must be at least 8 characters
                    </p>
                    @error('password')
                        <p class="text-red-400 text-sm mt-2">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="form-label">
                        <i class="fas fa-check-circle"></i>Confirm Password
                    </label>
                    <input type="password" name="password_confirmation"
                        class="form-input" placeholder="Re-enter your password" required>
                </div>

                <button type="submit" class="btn-register mt-6">
                    <i class="fas fa-user-check me-2"></i> Create Account
                </button>
            </form>

            <div class="login-link">
                <i class="fas fa-sign-in-alt me-1"></i>Already have an account?
                <a href="{{ route('login') }}">Sign in here</a>
            </div>
        </div>
    </div>
@endsection
