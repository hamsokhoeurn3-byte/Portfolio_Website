<nav class="nav" id="mainNav">
    <div class="nav__inner">
        <a href="#hero" class="nav__logo">
            <span class="nav__logo-bracket">&lt;</span>{{ explode(' ', $name)[0] }}<span class="nav__logo-bracket">/&gt;</span>
        </a>

        <ul class="nav__links" id="navLinks">
            <li><a href="#about"    class="nav__link">About</a></li>
            <li><a href="#skills"   class="nav__link">Skills</a></li>
            <li><a href="#experience" class="nav__link">Experience</a></li>
            <li><a href="#education" class="nav__link">Education</a></li>
            <li><a href="#services" class="nav__link">Services</a></li>
            <li><a href="#contact"  class="nav__link">Contact</a></li>
        </ul>

        <a href="#contact" class="btn btn--primary btn--sm">Hire Me</a>

        <button class="nav__toggle" id="navToggle" aria-label="Toggle menu">
            <i data-lucide="menu"></i>
        </button>
    </div>
</nav>
