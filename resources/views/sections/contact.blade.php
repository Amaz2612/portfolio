<section id="contact" class="section section--alt" aria-labelledby="contact-title">
    <div class="container contact">
        <div class="contact__intro">
            <header class="section__header" data-reveal>
                <span class="section__eyebrow">{{ __('site.contact.eyebrow') }}</span>
                <h2 id="contact-title">{{ __('site.contact.title') }}</h2>
                <p class="section__intro">{{ __('site.contact.intro') }}</p>
            </header>

            <ul class="contact__links" role="list">
                <li>
                    <a href="mailto:{{ config('portfolio.email') }}">
                        <x-icon name="mail" />
                        {{ config('portfolio.email') }}
                    </a>
                </li>
                <li>
                    <a href="{{ config('portfolio.github.profile_url') }}" target="_blank" rel="noopener">
                        <x-icon name="github" />
                        GitHub
                    </a>
                </li>
                {{-- LinkedIn alleen tonen als LINKEDIN_URL in .env is ingevuld. --}}
                @if (config('portfolio.linkedin_url'))
                    <li>
                        <a href="{{ config('portfolio.linkedin_url') }}" target="_blank" rel="noopener">
                            <x-icon name="linkedin" />
                            LinkedIn
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <form class="form contact__form" method="POST" action="{{ route('contact.store') }}" novalidate>
            @csrf

            {{-- Meldingen worden voorgelezen door screenreaders dankzij role="status"/"alert". --}}
            @if (session('contact_status'))
                <p class="alert alert--success" role="status">{{ session('contact_status') }}</p>
            @endif

            @error('form')
                <p class="alert alert--error" role="alert">{{ $message }}</p>
            @enderror

            @if ($errors->any() && ! $errors->has('form'))
                <p class="alert alert--error" role="alert">{{ __('site.contact.has_errors') }}</p>
            @endif

            <div class="form__row">
                <x-form.field name="name" :label="__('site.contact.name')" autocomplete="name" required />
                <x-form.field name="email" type="email" :label="__('site.contact.email')" autocomplete="email" required />
            </div>

            <x-form.field name="company" :label="__('site.contact.company')" autocomplete="organization" :hint="__('site.contact.optional')" />

            <x-form.field name="message" type="textarea" :label="__('site.contact.message')" rows="6" required />

            {{-- Honeypot: verborgen voor mensen (ook voor screenreaders), bots vullen het vaak wel in. --}}
            <div class="form__honeypot" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <button type="submit" class="btn btn--primary">{{ __('site.contact.submit') }}</button>
        </form>
    </div>
</section>
