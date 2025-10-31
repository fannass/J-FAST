<footer class="sm:p-10 site-footer">
    <div class="mx-auto max-w-screen-xl text-center">
        <a class="flex items-center justify-center text-2xl font-semibold text-white" href="/">
            <img class="h-10" src="{{ asset('img/logo terbaru/newlogo(withtext).png') }}" alt="J-FAST Logo" />
        </a>
        <p class="mx-auto my-6 text-white/90 sm:w-1/2">
            {!! setting('meta_description') !!}
        </p>
    <ul class="mb-6 flex flex-wrap items-center justify-center">
            <li>
                <a class="mx-2 hover:underline md:mx-3 text-white hover:opacity-90" href="{{ route('frontend.aboutus') }}" wire:navigate.hover>@lang('About')</a>
            </li>
            <li>
                <a class="mx-2 hover:underline md:mx-3 text-white hover:opacity-90" href="{{ route('privacy') }}" wire:navigate.hover>@lang('Privacy')</a>
            </li>
            <li>
                <a class="mx-2 hover:underline md:mx-3 text-white hover:opacity-90" href="{{ route('terms') }}" wire:navigate.hover>@lang('Terms')</a>
            </li>
            <li>
                <a class="mx-2 hover:underline md:mx-3 text-white hover:opacity-90" href="#">@lang('FAQs')</a>
            </li>
            <li>
                <a class="mx-2 hover:underline md:mx-3 text-white hover:opacity-90" href="{{ route('frontend.contact') }}" wire:navigate.hover>@lang('Contact')</a>
            </li>
        </ul>

    <x-frontend.social.all-social-url />

        <x-frontend.footer-license license='cc-by-sa' />

        <x-frontend.footer-credit />
    </div>
</footer>
