<?php
declare(strict_types=1);

$reels = require CONFIG_PATH . '/reels.php';
$items = $reels['items'] ?? [];
$profileUrl = $reels['profile_url'] ?? 'https://www.instagram.com/astrojagmohansapra/';
$hasEmbeds = false;
foreach ($items as $it) {
    if (!empty($it['embed_code']) && empty($it['file'])) {
        $hasEmbeds = true;
        break;
    }
}

if (!$items) {
    ?>
    <section class="section reels-section" id="reels" data-reveal>
        <div class="container">
            <header class="section-header center">
                <p class="eyebrow">Instagram</p>
                <h2>Follow Jagmohan Sapra</h2>
                <p>Add Instagram links in <code>config/reels.php</code> — videos will appear here automatically.</p>
            </header>
            <div class="reels-empty card center">
                <a class="btn btn-gold" href="<?= e($profileUrl) ?>" target="_blank" rel="noopener noreferrer">Open Instagram</a>
            </div>
        </div>
    </section>
    <?php
    return;
}
?>
<section class="section reels-section" id="reels" data-reveal>
    <div class="reels-section__glow" aria-hidden="true"></div>
    <div class="container">
        <header class="section-header center reels-header">
            <p class="eyebrow"><?= e($reels['section_eyebrow'] ?? 'Instagram') ?></p>
            <h2><?= e($reels['section_title'] ?? 'Latest from Jagmohan Sapra') ?></h2>
            <p><?= e($reels['section_text'] ?? '') ?></p>
           
        </header>

        <div class="reels-toolbar">
            <button type="button" class="reels-nav-btn" id="reels-prev" aria-label="Previous posts">&lsaquo;</button>
            <p class="reels-hint">Auto-sliding · Tap to play video</p>
            <button type="button" class="reels-nav-btn" id="reels-next" aria-label="Next posts">&rsaquo;</button>
        </div>

        <div class="reels-viewport" id="reels-viewport">
            <div class="reels-track" id="reels-track">
                <?php foreach ($items as $index => $item): ?>
                    <?php
                    $title = $item['title'] ?? ('Post ' . ($index + 1));
                    $caption = $item['caption'] ?? '';
                    $ig = $item['instagram_url'] ?? $profileUrl;
                    $file = $item['file'] ?? '';
                    $poster = $item['poster'] ?? '';
                    $embed = $item['embed_code'] ?? '';
                    $permalinkType = $item['permalink_type'] ?? 'p';
                    $embedUrl = $item['embed_url'] ?? (
                        $embed !== '' ? instagram_embed_url($embed, $permalinkType) : ''
                    );
                    $isEmbed = $file === '' && $embedUrl !== '';
                    ?>
                    <article class="reel-card<?= $isEmbed ? ' reel-card--embed' : '' ?>" data-reel-index="<?= (int) $index ?>">
                        <div class="reel-frame<?= $isEmbed ? ' reel-frame--embed' : '' ?>">
                            <?php if ($file !== ''): ?>
                                <video
                                    class="reel-video"
                                    playsinline
                                    muted
                                    loop
                                    preload="metadata"
                                    <?php if ($poster !== ''): ?>poster="<?= e(asset('images/' . $poster)) ?>"<?php endif; ?>
                                    data-src="<?= e(asset('videos/' . $file)) ?>"
                                    aria-label="<?= e($title) ?>"
                                ></video>
                                <button type="button" class="reel-sound" aria-pressed="false" aria-label="Toggle sound">
                                    <span class="reel-sound__muted" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
                                    </span>
                                    <span class="reel-sound__on" hidden aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 5L6 9H2v6h4l5 4V5z"/><path d="M19 5a8 8 0 010 14"/><path d="M15.5 8.5a4 4 0 010 7"/></svg>
                                    </span>
                                </button>
                                <div class="reel-play-badge" aria-hidden="true">AUTO</div>
                                <div class="reel-gradient" aria-hidden="true"></div>
                            <?php elseif ($isEmbed): ?>
                                <iframe
                                    class="reel-iframe"
                                    src="<?= e($embedUrl) ?>"
                                    title="<?= e($title) ?>"
                                    loading="<?= $index < 2 ? 'eager' : 'lazy' ?>"
                                    allowtransparency="true"
                                    allowfullscreen="true"
                                    frameborder="0"
                                    scrolling="no"
                                    allow="autoplay; encrypted-media; picture-in-picture; clipboard-write"
                                ></iframe>
                            <?php endif; ?>
                        </div>
                        <div class="reel-meta">
                            <h3><?= e($title) ?></h3>
                            <?php if ($caption !== ''): ?>
                                <p><?= e($caption) ?></p>
                            <?php endif; ?>
                            <a href="<?= e($ig) ?>" target="_blank" rel="noopener noreferrer" class="reel-ig-link">Open on Instagram</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="reels-dots" id="reels-dots" aria-hidden="true"></div>

        <div class="center-actions">
            <a class="btn btn-gold" href="<?= e($profileUrl) ?>" target="_blank" rel="noopener noreferrer">Follow on Instagram</a>
            <a class="btn btn-outline-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a>
        </div>
    </div>
</section>
<script src="<?= e(asset('js/reels.js')) ?>" defer></script>
<?php if ($hasEmbeds): ?>
<script async src="https://www.instagram.com/embed.js"></script>
<?php endif; ?>
