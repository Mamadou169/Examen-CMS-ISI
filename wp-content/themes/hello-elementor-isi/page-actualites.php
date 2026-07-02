<?php
/**
 * Template Name: Actualites Page Template
 * Template Post Type: page
 */

get_header();
?>

<!-- HERO -->
<section class="bg-primary-dark py-20 relative overflow-hidden">
  <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 1px 1px,rgba(255,255,255,.4) 1px,transparent 0);background-size:32px 32px"></div>
  <div class="relative max-w-7xl mx-auto px-6">
    <div class="badge bg-gold/20 text-gold border border-gold/30 mb-5 anim-1"><span class="material-symbols-outlined" style="font-size:13px">article</span>Blog & Presse</div>
    <h1 class="font-display font-black text-white text-5xl mb-4 anim-2">Actualites ISI SUPTECH</h1>
    <p class="text-white/70 text-lg max-w-xl anim-2">Suivez l'actualite de l'Institut, les succes des etudiants, les partenariats et les evenements tech.</p>
  </div>
</section>

<!-- CONTENU PRINCIPAL -->
<div class="max-w-7xl mx-auto px-6 py-16">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

    <!-- Articles -->
    <div class="lg:col-span-2">

      <!-- Article a la une -->
      <div class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm mb-8 group">
        <div class="img-zoom-wrap h-64">
          <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&q=70" class="w-full h-full object-cover" alt="">
        </div>
        <div class="p-7">
          <div class="flex items-center gap-3 mb-3">
            <span class="badge bg-gold text-gray-900">A la une</span>
            <span class="badge bg-primary-light text-primary">Evenement</span>
            <span class="text-slate-400 text-xs">15 Avril 2025</span>
          </div>
          <h2 class="font-display font-black text-2xl text-gray-900 mb-3 group-hover:text-primary transition-colors">ISI SUPTECH remporte le 1er prix du Hackathon Numerique d'Abidjan 2025</h2>
          <p class="text-slate-500 leading-relaxed mb-5">L'equipe "CodeForest" composee de 5 etudiants du Master RESI a remporte le premier prix (1 million FCFA) du hackathon organise par le Ministere de la Transition Numerique. Leur projet : une plateforme IA de detection precoce des maladies agricoles via drone et vision par ordinateur.</p>
          <a href="#" class="inline-flex items-center gap-1 text-primary font-semibold text-sm hover:gap-2 transition-all">Lire l'article complet <span class="material-symbols-outlined" style="font-size:16px">arrow_forward</span></a>
        </div>
      </div>

      <!-- Grille articles secondaires -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        <a href="#" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm group flex flex-col">
          <div class="img-zoom-wrap h-40">
            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=500&q=70" class="w-full h-full object-cover" alt="">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center gap-2 mb-2">
              <span class="badge bg-primary-light text-primary">Partenariat</span>
              <span class="text-slate-400 text-xs">10 Avril 2025</span>
            </div>
            <h3 class="font-display font-bold text-gray-900 text-base mb-2 group-hover:text-primary transition-colors flex-1">Nouveau partenariat avec Cisco Networking Academy</h3>
            <p class="text-slate-500 text-sm">ISI SUPTECH devient Cisco Academy officielle, permettant aux etudiants de passer leurs certifications CCNA/CCNP directement sur le campus.</p>
          </div>
        </a>

        <a href="#" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm group flex flex-col">
          <div class="img-zoom-wrap h-40">
            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=500&q=70" class="w-full h-full object-cover" alt="">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center gap-2 mb-2">
              <span class="badge bg-green-100 text-green-700">Insertion pro</span>
              <span class="text-slate-400 text-xs">3 Avril 2025</span>
            </div>
            <h3 class="font-display font-bold text-gray-900 text-base mb-2 group-hover:text-primary transition-colors flex-1">Promo 2024 : 97% des laureats employes en moins de 4 mois</h3>
            <p class="text-slate-500 text-sm">Un record historique pour l'ISI SUPTECH. La promotion 2024 affiche le meilleur taux d'insertion depuis la creation de l'etablissement.</p>
          </div>
        </a>

        <a href="#" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm group flex flex-col">
          <div class="img-zoom-wrap h-40">
            <img src="https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=500&q=70" class="w-full h-full object-cover" alt="">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center gap-2 mb-2">
              <span class="badge bg-purple-100 text-purple-700">IA & Innovation</span>
              <span class="text-slate-400 text-xs">28 Mars 2025</span>
            </div>
            <h3 class="font-display font-bold text-gray-900 text-base mb-2 group-hover:text-primary transition-colors flex-1">Ouverture du laboratoire d'Intelligence Artificielle</h3>
            <p class="text-slate-500 text-sm">Un nouveau labo IA equipe de stations GPU A100 (Nvidia) est desormais accessible aux etudiants de Master pour leurs projets de deep learning.</p>
          </div>
        </a>

        <a href="#" class="card-lift bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm group flex flex-col">
          <div class="img-zoom-wrap h-40">
            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=500&q=70" class="w-full h-full object-cover" alt="">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <div class="flex items-center gap-2 mb-2">
              <span class="badge bg-orange-100 text-orange-700">Conference</span>
              <span class="text-slate-400 text-xs">20 Mars 2025</span>
            </div>
            <h3 class="font-display font-bold text-gray-900 text-base mb-2 group-hover:text-primary transition-colors flex-1">ISI Tech Summit 2025 : 500 participants, 20 intervenants</h3>
            <p class="text-slate-500 text-sm">La 3eme edition de l'ISI Tech Summit a reuni les acteurs du numerique d'Afrique de l'Ouest. Replay disponible sur notre chaine YouTube.</p>
          </div>
        </a>

      </div>

      <!-- Pagination -->
      <div class="flex items-center gap-2 justify-center">
        <button class="w-9 h-9 rounded-lg bg-primary text-white text-sm font-bold">1</button>
        <button class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm hover:border-primary hover:text-primary transition-colors">2</button>
        <button class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm hover:border-primary hover:text-primary transition-colors">3</button>
        <span class="text-slate-400 px-1">...</span>
        <button class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 text-sm hover:border-primary hover:text-primary transition-colors">8</button>
      </div>
    </div>

    <!-- Sidebar -->
    <aside class="space-y-7">

      <!-- Recherche -->
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h4 class="font-display font-bold text-gray-900 text-sm mb-3">Rechercher</h4>
        <div class="relative">
          <input type="text" placeholder="Mot-cle..." class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm pr-10 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
          <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400" style="font-size:18px">search</span>
        </div>
      </div>

      <!-- Categories -->
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h4 class="font-display font-bold text-gray-900 text-sm mb-4">Categories</h4>
        <ul class="space-y-2">
          <li class="flex items-center justify-between text-sm py-2 border-b border-slate-50">
            <a href="#" class="text-slate-600 hover:text-primary transition-colors">Evenements</a>
            <span class="badge bg-primary-light text-primary">12</span>
          </li>
          <li class="flex items-center justify-between text-sm py-2 border-b border-slate-50">
            <a href="#" class="text-slate-600 hover:text-primary transition-colors">Partenariats</a>
            <span class="badge bg-primary-light text-primary">8</span>
          </li>
          <li class="flex items-center justify-between text-sm py-2 border-b border-slate-50">
            <a href="#" class="text-slate-600 hover:text-primary transition-colors">Insertion pro</a>
            <span class="badge bg-primary-light text-primary">15</span>
          </li>
          <li class="flex items-center justify-between text-sm py-2 border-b border-slate-50">
            <a href="#" class="text-slate-600 hover:text-primary transition-colors">Innovation & IA</a>
            <span class="badge bg-primary-light text-primary">6</span>
          </li>
          <li class="flex items-center justify-between text-sm py-2">
            <a href="#" class="text-slate-600 hover:text-primary transition-colors">Vie etudiante</a>
            <span class="badge bg-primary-light text-primary">10</span>
          </li>
        </ul>
      </div>

      <!-- Articles recents -->
      <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h4 class="font-display font-bold text-gray-900 text-sm mb-4">Articles recents</h4>
        <ul class="space-y-4">
          <li class="flex gap-3">
            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=120&q=60" class="w-14 h-14 rounded-lg object-cover flex-shrink-0" alt="">
            <div><a href="#" class="text-sm font-semibold text-gray-900 hover:text-primary transition-colors leading-tight block mb-1">ISI remporte le Hackathon 2025</a><div class="text-xs text-slate-400">15 Avril 2025</div></div>
          </li>
          <li class="flex gap-3">
            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=120&q=60" class="w-14 h-14 rounded-lg object-cover flex-shrink-0" alt="">
            <div><a href="#" class="text-sm font-semibold text-gray-900 hover:text-primary transition-colors leading-tight block mb-1">Partenariat Cisco Academy officialise</a><div class="text-xs text-slate-400">10 Avril 2025</div></div>
          </li>
          <li class="flex gap-3">
            <img src="https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=120&q=60" class="w-14 h-14 rounded-lg object-cover flex-shrink-0" alt="">
            <div><a href="#" class="text-sm font-semibold text-gray-900 hover:text-primary transition-colors leading-tight block mb-1">Ouverture du labo Intelligence Artificielle</a><div class="text-xs text-slate-400">28 Mars 2025</div></div>
          </li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="bg-primary rounded-2xl p-6">
        <h4 class="font-display font-bold text-white text-base mb-2">Newsletter ISI</h4>
        <p class="text-white/60 text-sm mb-4">Recevez les actualites directement dans votre boite mail.</p>
        <input type="email" placeholder="votre@email.com" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-2.5 text-sm text-white placeholder-white/40 mb-3 focus:outline-none focus:border-white/50">
        <button class="w-full bg-gold hover:bg-yellow-400 text-gray-900 py-2.5 rounded-xl font-bold text-sm transition-colors">S'abonner</button>
      </div>

    </aside>
  </div>
</div>

<?php
get_footer();
?>
