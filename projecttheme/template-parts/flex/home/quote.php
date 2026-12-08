<?php $quote = get_sub_field('quote_text'); ?>
<?php if ($quote) : ?>
  <section class="home-quote">
    <blockquote class="home-quote__text">
      <p><?php echo nl2br(esc_html($quote)); ?></p>
    </blockquote>
  </section>
<?php endif; ?>
