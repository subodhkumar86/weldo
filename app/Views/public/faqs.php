<section class="hero" style="padding:52px 0 60px;">
  <div class="container">
    <nav class="breadcrumbs"><a href="/">Home</a><span>/</span><span>FAQs</span></nav>
    <span class="hero-eyebrow">Help &amp; Clarity</span>
    <h1>Frequently Asked Questions</h1>
    <p class="hero-lead" style="margin-bottom:0;">Clear answers about WELDO's 100% cloud software, annual INR plans, installation timeline, and 50/50 payment terms.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="faq-item <?= $idx === 0 ? 'open' : '' ?>">
          <button type="button" class="faq-q" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
            <span><?= e($faq['question']) ?></span>
            <span>+</span>
          </button>
          <div class="faq-a"><?= e($faq['answer']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
