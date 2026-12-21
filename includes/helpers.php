<?php
declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function telephone(string $number): string
{
    return 'tel:' . str_replace(' ', '', $number);
}

function pageLink(string $key): string
{
    return $key === 'home' ? './' : $key . '.php';
}

function icon(string $name, int $size = 20): string
{
    $paths = [
        'arrow' => '<path d="M4 12h15m-6-6 6 6-6 6"/>',
        'out' => '<path d="M6 18 18 6M8 6h10v10"/>',
        'pin' => '<path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone' => '<path d="M7 3H4c-.6 0-1 .5-1 1 0 9 8 17 17 17 .5 0 1-.4 1-1v-3l-5-2-2 2c-3-1-6-4-7-7l2-2-2-5Z"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-13 5h3m3 0h2"/>',
        'heart' => '<path d="M20.8 9c0 4.2-8.8 9.8-8.8 9.8S3.2 13.2 3.2 9a4.6 4.6 0 0 1 8.8-1.8 4.6 4.6 0 0 1 8.8 1.8Z"/>',
        'chat' => '<path d="M20 11a8 8 0 0 1-8 8 8 8 0 0 1-3.6-.8L4 20l1.4-4.1A8 8 0 1 1 20 11Z"/><path d="M8.5 11h7"/>',
        'flask' => '<path d="M9 3h6m-5 0v6l-5.3 7.7A2.1 2.1 0 0 0 6.4 20h11.2a2.1 2.1 0 0 0 1.7-3.3L14 9V3m-6 11h8"/>',
        'scope' => '<path d="m12 3 4 2-4 7-4-2 4-7Zm-2 9-1 2m5-5c3 0 5 2.4 5 5.5A5.5 5.5 0 0 1 13.5 20H6m-2 0h16m-15-4h7"/>',
        'snow' => '<path d="M12 2v20M3.3 7l17.4 10m0-10L3.3 17M9 4l3 3 3-3m-6 16 3-3 3 3M4 10l4-1-1-4m10 14-1-4 4-1M7 19l1-4-4-1m16-4-4-1 1-4"/>',
        'shield' => '<path d="m12 3 8 3v5c0 5-4 8-8 10-4-2-8-5-8-10V6l8-3Zm-3 9 2 2 4-4"/>',
        'activity' => '<path d="M3 13h4l3-7 4 13 3-6h4"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'chevron' => '<path d="m6 9 6 6 6-6"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
        'whatsapp' => '<path d="M20 11.5a8.5 8.5 0 0 1-12.5 7.5L4 20l1-3.5A8.5 8.5 0 1 1 20 11.5Z"/><path d="M9.5 9c.2-.5.5-.5.8-.5h.5c.2 0 .4.1.5.4l.7 1.6c.1.2.1.4 0 .6l-.4.5c-.1.2-.2.3 0 .5.4.7 1.1 1.4 1.8 1.8.2.1.3 0 .5-.1l.5-.4c.2-.1.4-.1.6 0l1.6.7c.3.1.4.3.4.5v.5c0 .3 0 .6-.5.8-.6.3-1.7.4-3.4-.3-1.7-.7-3.3-2.3-4-4-.7-1.7-.6-2.8-.3-3.4Z"/>',
    ];

    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}
