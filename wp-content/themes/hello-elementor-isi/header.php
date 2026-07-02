<!DOCTYPE html>
<html lang="fr" class="scroll-smooth" <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Tailwind CSS and custom fonts/icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    
    <script>
      tailwind.config = {
        theme: { extend: {
          colors: { 
            primary:'#1f4085',
            'primary-dark':'#162e5f',
            'primary-mid':'#3a589e',
            'primary-light':'#dae2ff',
            gold:'#ffba2d',
            'gold-light':'#fff3d0',
            surface:'#f7f9fb' 
          },
          fontFamily: { 
            display:['"Public Sans"','sans-serif'], 
            body:['Inter','sans-serif'] 
          }
        }}
      }
    </script>
    <style>
      *{box-sizing:border-box}
      .material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;vertical-align:middle;display:inline-block}
      .nav-link{position:relative}.nav-link::after{content:'';position:absolute;bottom:-2px;left:0;width:0;height:2px;background:#1f4085;transition:width .25s ease}
      .nav-link:hover::after,.nav-link.active::after{width:100%}
      .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 11px;border-radius:9999px;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase}
      .card-lift{transition:transform .25s ease,box-shadow .25s ease}
      .card-lift:hover{transform:translateY(-5px);box-shadow:0 24px 64px rgba(31,64,133,.12)}
      @keyframes fadeInUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
      .anim-1{opacity:0;animation:fadeInUp .7s .15s ease forwards}
      .anim-2{opacity:0;animation:fadeInUp .7s .30s ease forwards}
      .timeline-item::before{content:'';position:absolute;left:-29px;top:6px;width:10px;height:10px;border-radius:50%;background:#1f4085;border:2px solid #fff;box-shadow:0 0 0 3px #1f4085}
      ::-webkit-scrollbar{width:5px}
      ::-webkit-scrollbar-thumb{background:#3a589e;border-radius:3px}
    </style>
    
    <?php wp_head(); ?>
</head>
<body <?php body_class("bg-surface font-body text-gray-900 antialiased"); ?>>
<?php wp_body_open(); ?>

<!-- HEADER -->
<header class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
  <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-3 group flex-shrink-0">
      <div class="w-11 h-11 bg-primary rounded-xl flex items-center justify-center text-white font-black text-[15px] shadow-lg group-hover:bg-primary-mid transition-colors">IS</div>
      <div class="hidden sm:block">
        <div class="font-display font-extrabold text-xl text-primary tracking-tight leading-none">ISI SUPTECH</div>
        <div class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase">Institut Superieur d'Informatique</div>
      </div>
    </a>
    
    <?php
    // Detect active page slug to highlight the active menu item
    $current_slug = '';
    if ( is_page() ) {
        global $post;
        $current_slug = $post->post_name;
    }
    ?>
    <nav class="hidden lg:flex items-center gap-8">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo is_front_page() ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">Accueil</a>
      <a href="<?php echo esc_url( home_url( '/formations/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo ($current_slug === 'formations') ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">Formations</a>
      <a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo ($current_slug === 'admissions') ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">Admissions</a>
      <a href="<?php echo esc_url( home_url( '/vie-etudiante/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo ($current_slug === 'vie-etudiante') ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">Vie Etudiante</a>
      <a href="<?php echo esc_url( home_url( '/actualites/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo ($current_slug === 'actualites') ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">Actualités</a>
      <a href="<?php echo esc_url( home_url( '/a-propos/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo ($current_slug === 'a-propos') ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">A Propos</a>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="nav-link font-display font-medium text-sm <?php echo ($current_slug === 'contact') ? 'active text-primary font-semibold' : 'text-slate-600 hover:text-primary'; ?>">Contact</a>
    </nav>
    <div class="flex items-center gap-3">
      <a href="#" class="hidden md:inline text-sm font-semibold text-slate-500 hover:text-primary px-3">Espace Etudiant</a>
      <a href="<?php echo esc_url( home_url( '/admissions/' ) ); ?>" class="bg-primary hover:bg-primary-mid text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-md transition-all">S'inscrire</a>
    </div>
  </div>
</header>
