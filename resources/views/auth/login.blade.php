@extends('layouts.storefront')

@section('body_class', 'auth-page auth-login-design')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,500;0,6..96,600;1,6..96,500&amp;family=Raleway:wght@400;500;600;700&amp;family=Reddit+Mono:wght@400;500&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0&amp;display=block">
    <link rel="stylesheet" href="{{ asset('storefront/auth.css') }}?v=20261128-2">
@endpush

@section('content')
    <main class="auth-shell login-stitch-shell" data-login-page>
        <section class="auth-visual login-stitch-editorial" aria-label="WholeMarket editorial overview">
            <div class="login-stitch-ring login-stitch-ring-large" aria-hidden="true"></div>
            <div class="login-stitch-ring login-stitch-ring-small" aria-hidden="true"></div>

            <div class="login-stitch-editorial-top">
                <a class="auth-brand login-stitch-brand" href="{{ route('market.index') }}" aria-label="WholeMarket home">
                    <span class="auth-mark login-stitch-mark" aria-hidden="true">W</span>
                    <span><strong>WholeMarket</strong><small>Wholesale made simple</small></span>
                </a>

                <div class="auth-visual-copy login-stitch-copy">
                    <p class="auth-overline">A calmer way to sell</p>
                    <h1>Your catalogue,<br>beautifully<br>presented.</h1>
                    <p>Manage your shop, showcase every saree, and stay connected with buyers from one focused workspace.</p>
                </div>

                <ul class="auth-benefits login-stitch-benefits">
                    <li>One dashboard for your whole catalogue</li>
                    <li>Professional storefronts ready to share</li>
                    <li>Simple tools for enquiries and growth</li>
                </ul>
            </div>

            <div class="login-stitch-lookbook">
                <div class="login-stitch-lookbook-media">
                    <img src="{{ asset('storefront/saree2.jpg') }}" alt="Model wearing a coral silk saree from a WholeMarket catalogue">
                    <div class="login-stitch-lookbook-scrim" aria-hidden="true"></div>
                    <div class="login-stitch-lookbook-card">
                        <div>
                            <span class="login-stitch-showcase-label"><i aria-hidden="true"></i> Curated showcase</span>
                            <strong>Banarasi &amp; Kanjeevaram Edit</strong>
                            <small>Direct-to-retailer wholesale lookbooks</small>
                        </div>
                        <div class="login-stitch-lookbook-stat"><b>1,420+</b><span>Active shops</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="auth-card login-stitch-form-panel" aria-labelledby="login-title">
            <div class="login-stitch-form-inner">
                <header class="auth-card-header login-stitch-form-header">
                    <p class="auth-overline">WholeMarket access</p>
                    <h2 id="login-title">Welcome back</h2>
                    <p class="auth-card-intro" id="login-role-subtitle">Sign in to continue managing your shop and catalogue.</p>
                </header>

                @if (session('status'))
                    <div class="auth-alert" role="status">{{ session('status') }}</div>
                @endif

                <div class="login-stitch-role-picker" data-login-roles>
                    <span class="login-stitch-visually-hidden">Account role</span>
                    <div class="login-stitch-role-track" role="tablist" aria-label="Select account role">
                        <span class="login-stitch-role-indicator" data-role-indicator aria-hidden="true"></span>
                        <button class="login-stitch-role-tab is-active" type="button" role="tab" data-role="seller" data-index="0" aria-selected="true">Seller</button>
                        <button class="login-stitch-role-tab" type="button" role="tab" data-role="retailer" data-index="1" aria-selected="false">Retailer</button>
                        <button class="login-stitch-role-tab" type="button" role="tab" data-role="admin" data-index="2" aria-selected="false">Admin</button>
                    </div>
                </div>

                <form class="auth-form login-stitch-form" method="post" action="{{ route('login.store') }}" data-login-form>
                    @csrf

                    <label class="login-stitch-field">
                        <span>Email address</span>
                        <span class="login-stitch-input-wrap">
                            <span class="material-symbols-outlined login-stitch-input-icon" aria-hidden="true">mail</span>
                            <input name="email" type="email" value="{{ old('email') }}" placeholder="you@atelier.com" inputmode="email" autocomplete="email" required autofocus>
                        </span>
                    </label>
                    @error('email')
                        <p class="auth-error login-stitch-error">{{ $message }}</p>
                    @enderror

                    <label class="login-stitch-field">
                        <span class="login-stitch-password-label"><span>Password</span><a href="{{ route('password.request') }}">Forgot your password?</a></span>
                        <span class="login-stitch-input-wrap">
                            <span class="material-symbols-outlined login-stitch-input-icon" aria-hidden="true">lock</span>
                            <input name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required data-password-input>
                            <button class="login-stitch-password-toggle" type="button" aria-label="Show password" data-password-toggle>
                                <span class="material-symbols-outlined" aria-hidden="true" data-password-icon>visibility</span>
                            </button>
                        </span>
                    </label>
                    @error('password')
                        <p class="auth-error login-stitch-error">{{ $message }}</p>
                    @enderror

                    <label class="auth-check login-stitch-remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Remember me on this device</span></label>

                    <button class="auth-primary login-stitch-submit" type="submit" data-login-submit>
                        <span data-login-submit-label>Sign in</span>
                        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <footer class="auth-footer login-stitch-footer">
                    <span>New seller on WholeMarket?</span>
                    <a href="{{ route('seller.signup') }}">Apply for an account <span class="material-symbols-outlined" aria-hidden="true">north_east</span></a>
                </footer>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        (() => {
            const root = document.querySelector('[data-login-page]');

            if (!root) {
                return;
            }

            const roleCopy = {
                seller: 'Sign in to continue managing your shop and catalogue.',
                retailer: 'Sign in to browse verified wholesale looms and place orders.',
                admin: 'Sign in to oversee marketplace approvals and merchant accounts.',
            };
            const roleTabs = [...root.querySelectorAll('[data-role]')];
            const roleIndicator = root.querySelector('[data-role-indicator]');
            const roleSubtitle = root.querySelector('#login-role-subtitle');
            const passwordInput = root.querySelector('[data-password-input]');
            const passwordToggle = root.querySelector('[data-password-toggle]');
            const passwordIcon = root.querySelector('[data-password-icon]');
            const form = root.querySelector('[data-login-form]');
            const submitButton = root.querySelector('[data-login-submit]');
            const submitLabel = root.querySelector('[data-login-submit-label]');

            roleTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const index = Number(tab.dataset.index);
                    const role = tab.dataset.role;

                    roleIndicator.style.transform = `translateX(${index * 100}%)`;
                    roleTabs.forEach((candidate) => {
                        const isActive = candidate === tab;
                        candidate.classList.toggle('is-active', isActive);
                        candidate.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    });

                    if (roleCopy[role]) {
                        roleSubtitle.textContent = roleCopy[role];
                    }
                });
            });

            passwordToggle?.addEventListener('click', () => {
                const shouldShow = passwordInput.type === 'password';
                passwordInput.type = shouldShow ? 'text' : 'password';
                passwordIcon.textContent = shouldShow ? 'visibility_off' : 'visibility';
                passwordToggle.setAttribute('aria-label', shouldShow ? 'Hide password' : 'Show password');
            });

            form?.addEventListener('submit', () => {
                submitButton.disabled = true;
                submitButton.setAttribute('aria-busy', 'true');
                submitLabel.textContent = 'Signing in…';
            });
        })();
    </script>
@endpush
