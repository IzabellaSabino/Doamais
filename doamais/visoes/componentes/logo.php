<a href="<?= e(url('/')) ?>" class="logo" aria-label="<?= e(config('app.nome')) ?>">
    <svg class="logo-drop" viewBox="0 0 48 60" aria-hidden="true">
        <path d="M24 2C24 2 4 26 4 38a20 20 0 0 0 40 0C44 26 24 2 24 2z" fill="#d6142f"/>
        <path d="M24 2C24 2 4 26 4 38a20 20 0 0 0 8 16C6 44 10 26 24 2z" fill="#a30018" opacity=".35"/>
        <ellipse cx="15" cy="34" rx="3.5" ry="7" fill="#fff" opacity=".45" transform="rotate(18 15 34)"/>
    </svg>
    <span class="logo-text">
        <strong><?= e(config('app.nome')) ?></strong>
        <small><?= e(config('app.slogan')) ?></small>
    </span>
</a>
