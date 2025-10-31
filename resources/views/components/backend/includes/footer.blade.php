<footer class="footer px-4 mt-4 site-footer">
    <div>
        @if (setting('show_copyright'))
            <small>
                @lang('Copyright') &copy; {{ date('Y') }}
                <a class="text-white/90" href="/">{{ app_name() }}</a>
            </small>
        @endif
    </div>
    <div class="ms-auto"><small class="text-white/90">{!! setting('footer_text') !!}</small></div>
</footer>
