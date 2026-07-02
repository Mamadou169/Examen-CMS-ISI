<?php
/**
 * Template Name: Formations Page Template
 * Template Post Type: page
 */

get_header();
?>

<!-- PAGE HERO -->
<section class="relative bg-primary-dark overflow-hidden py-24">
  <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 1px 1px,rgba(255,255,255,.3) 1px,transparent 0);background-size:32px 32px"></div>
  <div class="absolute right-0 top-0 w-1/2 h-full opacity-10">
    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=900&q=70" class="w-full h-full object-cover" alt="">
  </div>
  <div class="relative max-w-7xl mx-auto px-6">
    <div class="badge bg-gold/20 text-gold border border-gold/30 mb-5 anim-1">
      <span class="material-symbols-outlined" style="font-size:13px">book</span>
      Catalogue complet
    </div>
    <h1 class="font-display font-black text-white text-5xl leading-tight mb-4 anim-2">Nos Formations</h1>
    <p class="text-white/70 text-lg max-w-xl anim-3">Des programmes d'excellence de Bac+2 a Bac+5, concus pour repondre aux besoins du marche africain et international des technologies de l'information.</p>
    <!-- Breadcrumb -->
    <div class="flex items-center gap-2 mt-8 text-sm text-white/50">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Accueil</a>
      <span class="material-symbols-outlined text-white/30" style="font-size:16px">chevron_right</span>
      <span class="text-white/80">Formations</span>
    </div>
  </div>
</section>

<!-- STATS BAR -->
<div class="bg-white border-b border-slate-100 shadow-sm">
  <div class="max-w-7xl mx-auto px-6 py-5 grid grid-cols-2 md:grid-cols-4 gap-6 divide-x divide-slate-100">
    <div class="px-6 first:pl-0 text-center">
      <div class="font-display font-black text-3xl text-primary">12</div>
      <div class="text-xs text-slate-500 font-medium mt-1">Programmes disponibles</div>
    </div>
    <div class="px-6 text-center">
      <div class="font-display font-black text-3xl text-primary">5</div>
      <div class="text-xs text-slate-500 font-medium mt-1">Domaines de specialite</div>
    </div>
    <div class="px-6 text-center">
      <div class="font-display font-black text-3xl text-primary">Bac+2</div>
      <div class="text-xs text-slate-500 font-medium mt-1">Niveau d'entree minimum</div>
    </div>
    <div class="px-6 text-center">
      <div class="font-display font-black text-3xl text-primary">94%</div>
      <div class="text-xs text-slate-500 font-medium mt-1">Insertion professionnelle</div>
    </div>
  </div>
</div>

<!-- FILTRES + GRILLE DYNAMIQUE -->
<section class="max-w-7xl mx-auto px-6 py-16">

  <!-- Filtres -->
  <div class="flex flex-wrap gap-3 mb-12">
    <span class="text-sm font-semibold text-slate-500 self-center mr-2">Filtrer :</span>
    <button class="filter-btn active px-5 py-2 rounded-full border border-primary text-sm font-semibold">Tous</button>
    <button class="filter-btn px-5 py-2 rounded-full border border-slate-200 text-slate-600 text-sm font-semibold bg-white hover:border-primary hover:text-primary">Informatique</button>
    <button class="filter-btn px-5 py-2 rounded-full border border-slate-200 text-slate-600 text-sm font-semibold bg-white hover:border-primary hover:text-primary">Reseaux</button>
    <button class="filter-btn px-5 py-2 rounded-full border border-slate-200 text-slate-600 text-sm font-semibold bg-white hover:border-primary hover:text-primary">Management</button>
  </div>

  <!-- Section : Dynamic Custom Post Types (Programmes) -->
  <h2 class="font-display font-bold text-2xl text-gray-800 mb-6 flex items-center gap-2">
    <span class="w-1 h-6 bg-primary rounded-full inline-block"></span>
    Programmes de Formation (Licences et Masters)
  </h2>
  
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 mb-16">
    <?php
    $args = [
        'post_type'      => 'programme',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC'
    ];
    $prog_query = new WP_Query( $args );

    if ( $prog_query->have_posts() ) :
        $card_idx = 0;
        while ( $prog_query->have_posts() ) : $prog_query->the_post();
            $duree   = get_post_meta( get_the_ID(), 'duree', true );
            $diplome = get_post_meta( get_the_ID(), 'diplome', true );
            
            // Generate some nice search-optimized Unsplash images based on loop index
            $images = [
                'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&q=70',
                'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600&q=70',
                'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&q=70',
                'https://images.unsplash.com/photo-1555099962-4199c345e5dd?w=600&q=70'
            ];
            $img_url = $images[$card_idx % count($images)];
            
            // If post has a featured image, use it
            if ( has_post_thumbnail() ) {
                $img_url = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
            }
            ?>
            <a href="<?php the_permalink(); ?>" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col group">
              <div class="img-zoom-wrap h-48">
                <img src="<?php echo esc_url($img_url); ?>" class="w-full h-full object-cover" alt="<?php the_title_attribute(); ?>">
              </div>
              <div class="p-6 flex flex-col flex-1">
                <div class="flex items-center gap-2 mb-3">
                  <span class="badge bg-primary-light text-primary"><?php echo esc_html($diplome ? $diplome : 'Diplôme'); ?></span>
                  <span class="badge bg-surface text-slate-500 border border-slate-200">IT & Tech</span>
                </div>
                <h3 class="font-display font-bold text-lg text-gray-900 mb-2 group-hover:text-primary transition-colors"><?php the_title(); ?></h3>
                <p class="text-slate-500 text-sm leading-relaxed flex-1"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                  <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px">schedule</span> <?php echo esc_html($duree ? $duree : 'N/A'); ?></span>
                  <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px">group</span> 35 places</span>
                  <span class="text-primary font-semibold">Détails &rarr;</span>
                </div>
              </div>
            </a>
            <?php
            $card_idx++;
        endwhile;
        wp_reset_postdata();
    else :
        echo '<p class="col-span-3 text-center text-slate-500 py-12">Aucun programme trouvé dans le catalogue.</p>';
    endif;
    ?>
  </div>

  <!-- Secondary catalog list block (hardcoded mockup fallbacks for complete look) -->
  <h2 class="font-display font-bold text-2xl text-gray-800 mb-6 flex items-center gap-2">
    <span class="w-1 h-6 bg-gold rounded-full inline-block"></span>
    Autres formations et Pôle Gestion (BTS)
  </h2>
  
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
    <!-- BTS Informatique de Gestion -->
    <a href="#" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col group">
      <div class="img-zoom-wrap h-48">
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&q=70" class="w-full h-full object-cover" alt="BTS Informatique">
      </div>
      <div class="p-6 flex flex-col flex-1">
        <div class="flex items-center gap-2 mb-3">
          <span class="badge bg-gold-light text-yellow-800">Bac+2</span>
          <span class="badge bg-surface text-slate-500 border border-slate-200">BTS</span>
        </div>
        <h3 class="font-display font-bold text-lg text-gray-900 mb-2 group-hover:text-primary transition-colors">BTS Informatique de Gestion</h3>
        <p class="text-slate-500 text-sm leading-relaxed flex-1">Gestion de projets informatiques, comptabilité informatisée, ERP, bureautique avancée et développement d'applications de gestion.</p>
        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
          <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px">schedule</span> 2 ans</span>
          <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px">group</span> 50 places</span>
          <span class="text-primary font-semibold">Détails &rarr;</span>
        </div>
      </div>
    </a>

    <!-- Licence Management des SI -->
    <a href="#" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm flex flex-col group">
      <div class="img-zoom-wrap h-48">
        <img src="https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?w=600&q=70" class="w-full h-full object-cover" alt="Management SI">
      </div>
      <div class="p-6 flex flex-col flex-1">
        <div class="flex items-center gap-2 mb-3">
          <span class="badge bg-primary-light text-primary">Bac+3</span>
          <span class="badge bg-surface text-slate-500 border border-slate-200">Management</span>
        </div>
        <h3 class="font-display font-bold text-lg text-gray-900 mb-2 group-hover:text-primary transition-colors">Licence Management des SI</h3>
        <p class="text-slate-500 text-sm leading-relaxed flex-1">Gouvernance IT, ITIL, conduite du changement, gestion de projets agile, Scrum, audit informatique.</p>
        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
          <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px">schedule</span> 3 ans</span>
          <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px">group</span> 40 places</span>
          <span class="text-primary font-semibold">Détails &rarr;</span>
        </div>
      </div>
    </a>
  </div>

</section>

<!-- CTA ADMISSIONS -->
<section class="bg-primary py-16">
  <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-8">
    <div>
      <h2 class="font-display font-black text-3xl text-white mb-2">Pret a rejoindre ISI SUPTECH ?</h2>
      <p class="text-white/70">Les candidatures pour l'annee 2024-2025 sont ouvertes. Places limitees.</p>
    </div>
    <div class="flex gap-4 flex-shrink-0">
      <a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="bg-gold hover:bg-yellow-400 text-gray-900 px-8 py-3 rounded-xl font-bold text-sm transition-colors">Candidater maintenant</a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="bg-white/10 hover:bg-white/20 text-white border border-white/20 px-8 py-3 rounded-xl font-bold text-sm transition-colors">Nous contacter</a>
    </div>
  </div>
</section>

<?php
get_footer();
?>
