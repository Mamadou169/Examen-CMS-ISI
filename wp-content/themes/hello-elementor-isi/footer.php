<!-- FOOTER -->
<footer class="bg-primary-dark text-white/60 py-12 border-t border-white/5">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8">
    <div class="md:col-span-2">
      <div class="flex items-center gap-3 mb-4">
        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-black text-sm">IS</div>
        <span class="font-display font-extrabold text-lg text-white">ISI SUPTECH</span>
      </div>
      <p class="text-sm leading-relaxed max-w-sm">Institut Superieur d'Informatique et de Technologie. Former les experts numeriques du continent africain depuis 2003.</p>
    </div>
    
    <div>
      <h4 class="font-display font-bold text-white text-sm mb-4">Navigation</h4>
      <ul class="space-y-2 text-sm">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Accueil</a></li>
        <li><a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="hover:text-white transition-colors">Formations</a></li>
        <li><a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="hover:text-white transition-colors">Admissions</a></li>
        <li><a href="<?php echo esc_url( home_url( '/vie-etudiante/' ) ); ?>" class="hover:text-white transition-colors">Vie Etudiante</a></li>
        <li><a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="hover:text-white transition-colors">Actualités</a></li>
        <li><a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>" class="hover:text-white transition-colors">A Propos</a></li>
        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="hover:text-white transition-colors">Contact</a></li>
      </ul>
    </div>
    
    <div>
      <h4 class="font-display font-bold text-white text-sm mb-4">Contact</h4>
      <ul class="space-y-2 text-sm">
        <li class="flex items-start gap-2">
          <span class="material-symbols-outlined text-gold" style="font-size:16px;margin-top:2px">location_on</span>
          Abidjan, Cocody - Côte d'Ivoire
        </li>
        <li class="flex items-start gap-2">
          <span class="material-symbols-outlined text-gold" style="font-size:16px;margin-top:2px">phone</span>
          +225 27 22 XX XX XX
        </li>
        <li class="flex items-start gap-2">
          <span class="material-symbols-outlined text-gold" style="font-size:16px;margin-top:2px">mail</span>
          contact@isi-suptech.ci
        </li>
      </ul>
    </div>
  </div>
  
  <div class="max-w-7xl mx-auto px-6 mt-8 pt-6 border-t border-white/10 text-center text-xs">
    &copy; <?php echo date('Y'); ?> ISI SUPTECH. Tous droits réservés.
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
