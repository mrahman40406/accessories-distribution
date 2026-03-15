@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-wrapper" style="min-height: 100vh; display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);">
    <div class="login-card" style="background:white; padding:2.5rem; border-radius:1rem; box-shadow:0 20px 60px rgba(0,0,0,0.3); width:100%; max-width:420px; border-top: 5px solid #00d2ff;">

        <!-- Logo Section -->
        <div style="text-align:center; margin-bottom:1.5rem;">
            <div style="width:80px; height:80px; background:linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:1rem; box-shadow: 0 8px 20px rgba(0, 210, 255, 0.4);">
                <i class="fas fa-desktop" style="font-size:2.5rem; color:white;"></i>
            </div>
            <h1 style="font-size:1.6rem; font-weight:700; color:#1a1a2e; margin-bottom:0.3rem;">
                ICT Accessories
            </h1>
            <p style="font-size:0.85rem; color:#6b7280; margin:0;">
                Distribution Management System
            </p>
        </div>

        <div style="text-align:center; margin-bottom:1.5rem; padding:0.75rem; background:linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius:0.5rem; border:1px solid #bae6fd;">
            <i class="fas fa-user-shield" style="color:#0284c7; margin-right:0.5rem;"></i>
            <span style="color:#0369a1; font-size:0.9rem; font-weight:600;">Secure Login</span>
        </div>

        @if ($errors->any())
            <div style="background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; padding:0.75rem 1rem; border-radius:0.5rem; font-size:0.85rem; margin-bottom:1rem; display:flex; align-items:center; gap:0.5rem;">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div style="margin-bottom:1rem;">
                <label for="email" style="display:block; font-size:0.85rem; font-weight:600; color:#374151; margin-bottom:0.35rem;">
                    <i class="fas fa-envelope" style="color:#3b82f6; margin-right:0.5rem;"></i>Email Address
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autofocus
                    style="width:100%; border-radius:0.5rem; border:2px solid #e5e7eb; padding:0.7rem 0.9rem; font-size:0.95rem; outline:none; transition:all 0.2s;"
                    onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';"
                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none';"
                >
            </div>

            <div style="margin-bottom:1.5rem;">
                <label for="password" style="display:block; font-size:0.85rem; font-weight:600; color:#374151; margin-bottom:0.35rem;">
                    <i class="fas fa-lock" style="color:#3b82f6; margin-right:0.5rem;"></i>Password
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    style="width:100%; border-radius:0.5rem; border:2px solid #e5e7eb; padding:0.7rem 0.9rem; font-size:0.95rem; outline:none; transition:all 0.2s;"
                    onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';"
                    onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='none';"
                >
            </div>

            <button
                type="submit"
                style="width:100%; border:none; border-radius:0.5rem; background:linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%); color:white; font-weight:700; font-size:1rem; padding:0.75rem; cursor:pointer; transition:all 0.2s; box-shadow: 0 4px 15px rgba(0, 210, 255, 0.4);"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0, 210, 255, 0.5)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 210, 255, 0.4)';"
            >
                <i class="fas fa-sign-in-alt" style="margin-right:0.5rem;"></i> Login
            </button>
        </form>

        <!-- Footer Info -->
        <div style="margin-top:1.5rem; padding-top:1rem; border-top:1px dashed #e5e7eb; text-align:center;">
            <p style="font-size:0.75rem; color:#9ca3af; margin-bottom:0.5rem;">
                <i class="fas fa-info-circle" style="margin-right:0.3rem;"></i>Default Credentials
            </p>
            <div style="display:inline-flex; gap:1rem; font-size:0.8rem;">
                <span style="background:#f3f4f6; padding:0.3rem 0.6rem; border-radius:0.3rem; color:#374151;">
                    <i class="fas fa-envelope" style="color:#6b7280; margin-right:0.3rem; font-size:0.7rem;"></i>mahfuz.sks@outlook.com
                </span>
                <span style="background:#f3f4f6; padding:0.3rem 0.6rem; border-radius:0.3rem; color:#374151;">
                    <i class="fas fa-key" style="color:#6b7280; margin-right:0.3rem; font-size:0.7rem;"></i>12345678
                </span>
            </div>
        </div>
    </div>
</div>
@endsection