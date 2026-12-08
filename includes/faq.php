<?php
declare(strict_types=1);
/** @var array<int,array{q:string,a:string}> $faqs */
$faqs = $faqs ?? [];
$faqTitle = $faqTitle ?? 'Frequently Asked Questions';
$faqId = $faqId ?? 'faq';
if (!$faqs) {
    return;
}
?>
<section class="section faq-section" id="<?= e($faqId) ?>" data-reveal>
    <div class="container narrow">
        <header class="section-header center">
            <p class="eyebrow">FAQ</p>
            <h2><?= e($faqTitle) ?></h2>
        </header>
        <div class="faq-list" data-accordion>
            <?php foreach ($faqs as $i => $item): ?>
                <div class="faq-item">
                    <h3>
                        <button type="button" class="faq-trigger" aria-expanded="false" aria-controls="<?= e($faqId) ?>-panel-<?= (int) $i ?>" id="<?= e($faqId) ?>-btn-<?= (int) $i ?>">
                            <span><?= e($item['q'] ?? '') ?></span>
                            <span class="faq-icon" aria-hidden="true"></span>
                        </button>
                    </h3>
                    <div class="faq-panel" id="<?= e($faqId) ?>-panel-<?= (int) $i ?>" role="region" aria-labelledby="<?= e($faqId) ?>-btn-<?= (int) $i ?>" hidden>
                        <p><?= e($item['a'] ?? '') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
