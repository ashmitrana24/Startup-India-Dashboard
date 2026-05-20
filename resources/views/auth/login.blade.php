<x-guest-layout>
    <!-- Title / Subtitle -->
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold tracking-tight" style="color:var(--text-primary);">Welcome Back</h2>
        <p class="text-xs mt-1" style="color:var(--text-muted);">Sign in to access your administrative workspace.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-bold uppercase tracking-wider" style="color:var(--text-muted);">Email Address</label>
            <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                   class="w-full px-4 py-3 bg-gray-50/50 dark:bg-slate-800/40 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[var(--accent)] transition-all"
                   style="border-color:var(--border); color:var(--text-primary);">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <div class="flex justify-between items-center">
                <label for="password" class="block text-xs font-bold uppercase tracking-wider" style="color:var(--text-muted);">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs hover:underline transition-all" style="color:var(--accent);" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full px-4 py-3 bg-gray-50/50 dark:bg-slate-800/40 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[var(--accent)] transition-all"
                   style="border-color:var(--border); color:var(--text-primary);">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me" type="checkbox" name="remember" 
                       class="rounded border-gray-300 dark:border-slate-700 text-[var(--accent)] shadow-sm focus:ring-[var(--accent)] bg-transparent">
                <span class="ms-2 text-xs font-medium" style="color:var(--text-muted);">Remember this device</span>
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full py-3 bg-gradient-to-r from-gray-900 to-gray-800 dark:from-white dark:to-gray-100 text-white dark:text-gray-900 rounded-xl text-xs font-bold uppercase tracking-wider shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">
                Sign In
            </button>
        </div>
    </form>
</x-guest-layout>
