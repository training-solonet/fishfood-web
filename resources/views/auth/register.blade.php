<x-guest-layout>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .bubble {
            position: absolute;
            bottom: -100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: rise 15s infinite ease-in;
        }

        .bubble:nth-child(1) { left: 10%; width: 80px; height: 80px; animation-delay: 0s; }
        .bubble:nth-child(2) { left: 20%; width: 60px; height: 60px; animation-delay: 2s; }
        .bubble:nth-child(3) { left: 35%; width: 100px; height: 100px; animation-delay: 4s; }
        .bubble:nth-child(4) { left: 50%; width: 70px; height: 70px; animation-delay: 0s; }
        .bubble:nth-child(5) { left: 65%; width: 90px; height: 90px; animation-delay: 3s; }
        .bubble:nth-child(6) { left: 80%; width: 75px; height: 75px; animation-delay: 1s; }

        @keyframes rise {
            0% {
                bottom: -100px;
                transform: translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                bottom: 110%;
                transform: translateX(100px);
                opacity: 0;
            }
        }

        .register-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 520px;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            font-size: 3.5rem;
            margin-bottom: 0.5rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .logo-text {
            font-size: 1.875rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .welcome-text {
            color: #6b7280;
            font-size: 0.95rem;
        }

        .alert-error {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .alert-error ul {
            margin-top: 0.5rem;
            padding-left: 1.25rem;
        }

        .alert-error li {
            margin-top: 0.25rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #374151;
            font-weight: 600;
            font-size: 0.875rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            font-family: 'Instrument Sans', sans-serif;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        input[type="text"]:hover,
        input[type="email"]:hover,
        input[type="password"]:hover {
            border-color: #9ca3af;
        }

        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
            display: none;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            background: linear-gradient(90deg, #ef4444, #f59e0b, #10b981);
        }

        .terms-group {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        input[type="checkbox"] {
            width: 1.25rem;
            height: 1.25rem;
            min-width: 1.25rem;
            border: 2px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 0.125rem;
        }

        input[type="checkbox"]:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .terms-text {
            color: #6b7280;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .terms-text a {
            color: #667eea;
            text-decoration: underline;
            font-weight: 500;
        }

        .terms-text a:hover {
            color: #764ba2;
        }

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .login-link {
            color: #667eea;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .login-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.875rem 2rem;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .back-home {
            position: absolute;
            top: 2rem;
            left: 2rem;
            z-index: 20;
        }

        .back-home a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .back-home a:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(-5px);
        }

        .feature-badges {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 20px;
            font-size: 0.75rem;
            color: #667eea;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 640px) {
            body {
                padding: 1rem;
            }

            .register-card {
                padding: 2rem 1.5rem;
            }

            .logo {
                font-size: 3rem;
            }

            .logo-text {
                font-size: 1.5rem;
            }

            .form-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-register {
                width: 100%;
            }

            .back-home {
                top: 1rem;
                left: 1rem;
            }

            .back-home a {
                padding: 0.625rem 1rem;
                font-size: 0.75rem;
            }

            .feature-badges {
                flex-direction: column;
            }

            .badge {
                justify-content: center;
            }
        }
    </style>

    <div class="bg-animation">
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
    </div>

    <div class="back-home">
        <a href="/">
            <span>←</span>
            <span>Back to Home</span>
        </a>
    </div>

    <div class="register-container">
        <div class="register-card">
            <div class="logo-section">
                <div class="logo">🐠</div>
                <h1 class="logo-text">Join SmartFeed</h1>
                <p class="welcome-text">Create your account and start feeding smarter!</p>
            </div>

            <x-validation-errors class="alert-error" />

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <x-label for="name" value="{{ __('Full Name') }}" />
                    <x-input 
                        id="name" 
                        type="text" 
                        name="name" 
                        :value="old('name')" 
                        placeholder="John Doe"
                        required 
                        autofocus
                        autocomplete="name"
                    />
                </div>

                <div class="form-group">
                    <x-label for="email" value="{{ __('Email Address') }}" />
                    <x-input 
                        id="email" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        placeholder="your@email.com"
                        required
                        autocomplete="username"
                    />
                </div>

                <div class="form-group">
                    <x-label for="password" value="{{ __('Password') }}" />
                    <x-input 
                        id="password" 
                        type="password" 
                        name="password" 
                        placeholder="Min. 8 characters"
                        required
                        autocomplete="new-password"
                    />
                    <div class="password-strength">
                        <div class="password-strength-bar"></div>
                    </div>
                </div>

                <div class="form-group">
                    <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                    <x-input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        placeholder="Re-enter your password"
                        required
                        autocomplete="new-password"
                    />
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="terms-group">
                        <x-checkbox id="terms" name="terms" required />
                        <label for="terms" class="terms-text">
                            {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                'terms_of_service' => '<a href="'.route('terms.show').'" target="_blank">Terms of Service</a>',
                                'privacy_policy' => '<a href="'.route('policy.show').'" target="_blank">Privacy Policy</a>',
                            ]) !!}
                        </label>
                    </div>
                @endif

                <div class="form-footer">
                    <a href="{{ route('login') }}" class="login-link">
                        {{ __('Already registered?') }}
                    </a>
                    
                    <x-button class="btn-register">
                        {{ __('Create Account') }}
                    </x-button>
                </div>
            </form>

            <div class="feature-badges">
                <span class="badge">
                    <span>⏰</span>
                    <span>Auto Scheduling</span>
                </span>
                <span class="badge">
                    <span>🔒</span>
                    <span>Secure</span>
                </span>
                <span class="badge">
                    <span>📱</span>
                    <span>Remote Access</span>
                </span>
            </div>
        </div>
    </div>

    <script>
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.querySelector('.password-strength-bar');
        const strengthContainer = document.querySelector('.password-strength');

        passwordInput.addEventListener('input', function() {
            const value = this.value;
            let strength = 0;

            if (value.length > 0) {
                strengthContainer.style.display = 'block';
            } else {
                strengthContainer.style.display = 'none';
                return;
            }

            if (value.length >= 8) strength += 25;
            if (value.length >= 12) strength += 25;
            if (/[a-z]/.test(value) && /[A-Z]/.test(value)) strength += 25;
            if (/[0-9]/.test(value) && /[^a-zA-Z0-9]/.test(value)) strength += 25;

            strengthBar.style.width = strength + '%';
        });

        // Password confirmation validation
        const confirmPassword = document.getElementById('password_confirmation');
        confirmPassword.addEventListener('input', function() {
            if (this.value && this.value !== passwordInput.value) {
                this.style.borderColor = '#ef4444';
            } else if (this.value) {
                this.style.borderColor = '#10b981';
            } else {
                this.style.borderColor = '#e5e7eb';
            }
        });

        // Add smooth focus transitions
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.01)';
                this.parentElement.style.transition = 'transform 0.3s ease';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</x-guest-layout>