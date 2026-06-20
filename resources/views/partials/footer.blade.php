<footer class="footer">
    <div class="container">
        <div class="footer__inner">
            <p class="footer__copy">&copy; {{ date('Y') }} {{ $name }}. Built with Laravel &amp; ❤️</p>
            <div class="footer__socials">
                <a href="{{ $github }}"   target="_blank" aria-label="GitHub">  <i data-lucide="github"></i></a>
                <a href="{{ $linkedin }}" target="_blank" aria-label="LinkedIn"><i data-lucide="linkedin"></i></a>
                @if($twitter)
                <a href="{{ $twitter }}"  target="_blank" aria-label="Twitter"> <i data-lucide="twitter"></i></a>
                @endif
            </div>
        </div>
    </div>
</footer>
