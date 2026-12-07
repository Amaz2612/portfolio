<x-layouts.admin :title="__('admin.auth.title')">
    <div class="login">
        <h1 class="login__title">{{ __('admin.auth.title') }}</h1>
        <p class="text-muted">{{ __('admin.auth.intro') }}</p>

        <form method="POST" action="{{ route('admin.login.store') }}" class="form login__form">
            @csrf

            <x-form.field name="email" type="email" :label="__('admin.auth.email')" autocomplete="username" required autofocus />
            <x-form.field name="password" type="password" :label="__('admin.auth.password')" autocomplete="current-password" required />

            <label class="form__check">
                <input type="checkbox" name="remember" value="1">
                {{ __('admin.auth.remember') }}
            </label>

            <button type="submit" class="btn btn--primary">{{ __('admin.auth.submit') }}</button>
        </form>
    </div>
</x-layouts.admin>
