@extends('layouts.app')

@section('title', 'قريباً')
@section('header', 'قريباً (Under Construction)')

@section('content')
<div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 60vh; text-align: center;">
    <div style="background: var(--bg-card); padding: 40px; border-radius: 12px; border: 1px solid var(--border-color); max-width: 400px;">
        <i class="bi bi-tools" style="font-size: 48px; color: var(--accent); margin-bottom: 20px; display: block;"></i>
        <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 10px; color: var(--text-primary);">هذه الصفحة قيد التطوير</h2>
        <p style="font-size: 14px; color: var(--text-secondary); margin-bottom: 24px;">
            نحن نعمل حالياً على بناء هذه الشاشة كجزء من نظام الـ ERP الشامل. يمكنك العودة قريباً أو استكشاف شجرة الحسابات ولوحة التحكم الرئيسية.
        </p>
        <a href="{{ route('dashboard') }}" class="btn" style="background: var(--accent); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600;">العودة للوحة التحكم</a>
    </div>
</div>
@endsection
