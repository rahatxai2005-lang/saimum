@extends('layout')

@section('title', __('auth.login.title'))

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
  <div class="w-full max-w-md overflow-hidden" style="border-radius: 1rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 10px 15px rgba(0, 0, 0, 0.08); background: white;">
    <div class="bg-blue-600 p-6 text-center">
      <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-graduation-cap text-white text-2xl"></i>
      </div>
      <h1 class="text-2xl font-bold text-white">{{ __('auth.login.heading') }}</h1>
      <p class="text-white text-opacity-80 mt-1">{{ __('auth.login.subtitle') }}</p>
    </div>
    
    <div class="p-8">
      @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-200 text-red-700 rounded-lg p-4 flex items-center">
          <i class="fas fa-exclamation-circle mr-2"></i>
          <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      
      <form class="space-y-6" action="{{ route('login') }}" method="POST">
        @csrf
        <div>
          <label class="block text-gray-700 text-sm font-medium mb-2" for="email">
            {{ __('auth.login.email') }}
          </label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <i class="fas fa-user text-gray-400"></i>
            </div>
            <input 
              id="email" 
              name="email" 
              type="email" 
              autocomplete="email" 
              required 
              value="{{ old('email') }}" 
              class="w-full px-3 py-3 pl-10 border border-gray-300 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
              placeholder="{{ __('auth.login.email_placeholder') }}"
            >
          </div>
        </div>
        
        <div>
          <label class="block text-gray-700 text-sm font-medium mb-2" for="password">
            {{ __('auth.login.password') }}
          </label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <i class="fas fa-lock text-gray-400"></i>
            </div>
            <input 
              id="password" 
              name="password" 
              type="password" 
              autocomplete="current-password" 
              required 
              class="w-full px-3 py-3 pl-10 border border-gray-300 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
              placeholder="{{ __('auth.login.password_placeholder') }}"
            >
          </div>
        </div>
        
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input 
              id="remember_me" 
              name="remember" 
              type="checkbox" 
              class="h-4 w-4 text-blue-600 rounded focus:ring-blue-500"
            >
            <label for="remember_me" class="ml-2 block text-sm text-gray-700">
              {{ __('auth.login.remember') }}
            </label>
          </div>
          <a href="#" class="text-sm text-blue-600 hover:underline">
            {{ __('auth.login.forgot') }}
          </a>
        </div>
        
        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
          <i class="fas fa-sign-in-alt mr-2"></i>
          {{ __('auth.login.button') }}
        </button>
      </form>
      
      <div class="mt-8 pt-6 border-t border-gray-200 text-center">
        <p class="text-sm text-gray-600">
          {{ __('auth.login.no_account') }}
          <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">{{ __('auth.login.register_link') }}</a>
        </p>
      </div>
    </div>
  </div>
</div>

@endsection