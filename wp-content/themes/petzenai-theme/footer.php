<!-- Footer -->
<footer class="footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand-logo">
          <span class="logo-icon">🐾</span> PetZen<span>AI</span>
        </div>
        <p class="footer-brand-desc">Free diet planning and pet care tools for healthier, happier pets across America. Your trusted partner in pet wellness.</p>
        <div class="footer-socials">
          <?php $fb = get_theme_mod('petzenai_social_facebook',''); ?>
          <?php if($fb): ?><a href="<?php echo esc_url($fb); ?>" class="footer-social" aria-label="Facebook" target="_blank" rel="noopener">📘</a><?php endif; ?>
          <?php $ig = get_theme_mod('petzenai_social_instagram',''); ?>
          <?php if($ig): ?><a href="<?php echo esc_url($ig); ?>" class="footer-social" aria-label="Instagram" target="_blank" rel="noopener">📸</a><?php endif; ?>
          <?php $tw = get_theme_mod('petzenai_social_twitter',''); ?>
          <?php if($tw): ?><a href="<?php echo esc_url($tw); ?>" class="footer-social" aria-label="Twitter" target="_blank" rel="noopener">🐦</a><?php endif; ?>
          <?php $yt = get_theme_mod('petzenai_social_youtube',''); ?>
          <?php if($yt): ?><a href="<?php echo esc_url($yt); ?>" class="footer-social" aria-label="YouTube" target="_blank" rel="noopener">▶️</a><?php endif; ?>
        </div>
      </div>
      <div>
        <h4 class="footer-col-title">Quick Links</h4>
        <ul class="footer-links">
          <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
          <li><a href="<?php echo home_url('/tools/'); ?>">All Tools</a></li>
          <li><a href="<?php echo home_url('/about/'); ?>">About Us</a></li>
          <li><a href="<?php echo home_url('/blog/'); ?>">Blog</a></li>
          <li><a href="<?php echo home_url('/contact/'); ?>">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4 class="footer-col-title">Our Tools</h4>
        <ul class="footer-links">
          <li><a href="<?php echo home_url('/tools/pet-food-portion-calculator/'); ?>">Food Calculator</a></li>
          <li><a href="<?php echo home_url('/tools/pet-age-calculator/'); ?>">Age Calculator</a></li>
          <li><a href="<?php echo home_url('/tools/pet-vaccination-schedule/'); ?>">Vaccine Tracker</a></li>
          <li><a href="<?php echo home_url('/tools/ai-pet-name-generator/'); ?>">Name Generator</a></li>
          <li><a href="<?php echo home_url('/tools/pet-exercise-calculator/'); ?>">Exercise Planner</a></li>
        </ul>
      </div>
      <div>
        <h4 class="footer-col-title">Contact</h4>
        <ul class="footer-links">
          <li>📧 support@petzenai.com</li>
          <li>🕐 Mon–Fri: 9AM–8PM EST</li>
          <li>🕐 Sat–Sun: 10AM–4PM EST</li>
        </ul>
      </div>
      <div>
        <h4 class="footer-col-title">Our Other Sites</h4>
        <ul class="footer-links">
          <li><a href="https://gramscupsconverter.com/" target="_blank" rel="noopener">Grams to Cups Converter</a></li>
        </ul>
      </div>
    </div>
    <?php
    require_once get_template_directory() . '/inc/tool-registry.php';
    $pz_f_counts = [];
    foreach ( pz_get_published_tools() as $pz_ft ) { $pz_f_counts[ $pz_ft['cat'] ] = ( $pz_f_counts[ $pz_ft['cat'] ] ?? 0 ) + 1; }
    ?>
    <nav class="footer-cats" aria-label="Browse tools by category">
      <h4 class="footer-col-title">Browse Tools by Category</h4>
      <ul>
        <?php foreach ( pz_get_tool_categories() as $pz_fslug => $pz_fc ) : if ( empty( $pz_f_counts[ $pz_fslug ] ) ) continue; ?>
        <li><a href="<?php echo esc_url( home_url( '/tools/' . $pz_fslug . '/' ) ); ?>"><?php echo esc_html( $pz_fc['icon'] . ' ' . $pz_fc['label'] ); ?> <em><?php echo (int) $pz_f_counts[ $pz_fslug ]; ?></em></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="footer-bottom">
      <p>© <?php echo date('Y'); ?> PetZenAI. All rights reserved.</p>
      <div class="footer-bottom-links">
        <a href="<?php echo home_url('/privacy-policy/'); ?>">Privacy Policy</a>
        <a href="<?php echo home_url('/terms-of-service/'); ?>">Terms of Service</a>
        <a href="<?php echo home_url('/sitemap_index.xml'); ?>">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
