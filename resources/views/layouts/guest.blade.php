@extends('layouts.base')

@section('page-styles')
    <style>
        .brand-panel { background: radial-gradient(ellipse at 90% 85%, var(--brand-strong) 0%, transparent 55%), var(--brand-dark); }
        .brand-button { background:var(--brand-logo); }
        .brand-button:hover { background:var(--brand-hover); }
        /* Fit the entry screen to the viewport; allow accessible overflow when needed. */
        .login-shell { min-height: 100vh; min-height: 100dvh; display: grid; grid-template-columns: 1fr 1fr; }
        .brand-panel { padding: clamp(20px, 4vw, 48px); padding-block: clamp(18px, 4vh, 36px); gap: 16px; }
        .brand-content { margin: 0; }
        .brand-content h1 { font-size: clamp(32px, 3.2vw, 44px); line-height: 1.12; }
        .brand-content > p { margin-block: 10px; }
        .brand-preview { display: block; margin-top: 20px; padding: 12px; }
        .brand-preview svg { height: clamp(48px, 12vh, 90px); }
        .login-panel { padding: 24px clamp(20px, 4vw, 48px); }
        .login-card { max-width: 360px; }
        .login-card h2 { font-size: 28px; line-height: 1.2; }
        .login-fields { margin-top: 16px; display: grid; gap: 12px; }
        .login-fields > * { margin: 0; }
        .login-fields input:not([type=checkbox]), .brand-button { min-height: 42px; padding-block: 8px; font-size: 14px; }
        .login-footer { margin-top: 20px; }
        @media (max-height: 700px) and (min-width: 900px) {
            .brand-panel { padding-block: 20px; gap: 12px; }
            .brand-preview { margin-top: 14px; }
            .brand-preview svg { height: 56px; }
            .login-panel { padding-block: 16px; }
        }
        @media (max-height: 520px) and (min-width: 900px) {
            .brand-preview { display: none; }
        }
        @media (max-width: 899px) {
            .login-shell { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .brand-panel { padding: 16px 20px; }
            .brand-content, .brand-footer { display: none; }
            .login-panel { padding: 18px 20px; }
            .login-card { max-width: 400px; }
            .login-fields input:not([type=checkbox]) { font-size: 16px; min-height: 44px; }
            .brand-button { min-height: 44px; }
        }
        @media (max-width: 899px) and (max-height: 650px) {
            .brand-panel { padding-block: 10px; }
            .login-panel { padding-block: 12px; }
            .login-card h2 { font-size: 25px; }
            .login-fields { gap: 8px; margin-top: 10px; }
            .login-footer { margin-top: 12px; }
        }
    </style>
@endsection
