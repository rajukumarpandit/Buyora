@extends('layouts.frontend')

@section('title', 'Login - Bagru / Buyora')

@section('content')
<div class="bg-gray-50 py-16">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-serif font-bold text-gray-900 tracking-tighter">Welcome Back</h1>
                <p class="text-gray-500 mt-2 text-sm font-medium">Log in to your account to continue shopping.</p>
            </div>

            @if ($errors->any())
                <div class="p-4 mb-6 text-sm text-red-800 rounded-xl bg-red-50 border border-red-100 font-medium">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">Email Address</label>
                    <input type="email" name="email" id="email" required value="{{ old('email') }}" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium placeholder-gray-400" 
                           placeholder="you@example.com">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                        <a href="#" class="text-xs font-bold text-brand-600 hover:text-brand-700">Forgot password?</a>
                    </div>
                    <input type="password" name="password" id="password" required 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all outline-none text-gray-900 font-medium placeholder-gray-400" 
                           placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-brand-600 rounded border-gray-300 focus:ring-brand-500 cursor-pointer">
                    <label for="remember" class="ml-2 text-sm font-medium text-gray-600 cursor-pointer">Remember my preference</label>
                </div>

                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3.5 rounded-xl transition-colors shadow-sm hover:shadow-md cursor-pointer">
                    Sign In
                </button>
            </form>

            <div class="mt-8 text-center text-sm font-medium text-gray-600">
                Don't have an account? <a href="{{ route('register') }}" class="text-brand-600 font-bold hover:underline">Sign up now</a>
            </div>
            
        </div>
    </div>
</div>
@endsection
