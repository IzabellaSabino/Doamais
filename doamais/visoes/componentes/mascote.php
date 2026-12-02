<?php /** @var bool $heart */ $heart = $heart ?? false; ?>
<svg class="mascot" viewBox="0 0 200 240" role="img" aria-label="Mascote gota de sangue">
    <path d="M100 6C100 6 18 96 18 152a82 82 0 0 0 164 0C182 96 100 6 100 6z" fill="#ef2f46"/>
    <path d="M100 6C100 6 18 96 18 152a82 82 0 0 0 40 70C22 190 40 90 100 6z" fill="#b30f27" opacity=".45"/>
    <ellipse cx="62" cy="100" rx="9" ry="22" fill="#fff" opacity=".4" transform="rotate(22 62 100)"/>
    <path d="M68 138q11-14 22 0" fill="none" stroke="#5a0714" stroke-width="6" stroke-linecap="round"/>
    <path d="M110 138q11-14 22 0" fill="none" stroke="#5a0714" stroke-width="6" stroke-linecap="round"/>
    <circle cx="58" cy="160" r="11" fill="#ff8da1" opacity=".85"/>
    <circle cx="142" cy="160" r="11" fill="#ff8da1" opacity=".85"/>
    <path d="M84 156q16 30 32 0z" fill="#6b0818"/>
    <path d="M92 168q8 8 16 0q-8-5-16 0z" fill="#ff6b81"/>
    <?php if ($heart): ?>
        <path d="M100 214c-24-16-34-26-34-38a16 16 0 0 1 34-6a16 16 0 0 1 34 6c0 12-10 22-34 38z" fill="#ffd1da" stroke="#fff" stroke-width="4"/>
    <?php else: ?>
        <circle cx="22" cy="168" r="16" fill="#fff"/><circle cx="178" cy="150" r="16" fill="#fff"/>
    <?php endif; ?>
</svg>
