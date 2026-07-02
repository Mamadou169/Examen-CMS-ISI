<?php
/**
 * Template Name: A Propos Page Template
 * Template Post Type: page
 */

get_header();
?>

<!-- HERO -->
<section class="relative overflow-hidden min-h-[440px] flex items-center">
  <div class="absolute inset-0">
    <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=1600&q=70" class="w-full h-full object-cover" alt="">
    <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/96 to-primary-dark/70"></div>
  </div>
  <div class="relative max-w-7xl mx-auto px-6 py-24 flex flex-col lg:flex-row items-center gap-16">
    <div class="flex-1">
      <div class="badge bg-gold/20 text-gold border border-gold/30 mb-5 anim-1"><span class="material-symbols-outlined" style="font-size:13px">info</span>Notre histoire</div>
      <h1 class="font-display font-black text-white text-5xl leading-tight mb-4 anim-2">A Propos d'ISI SUPTECH</h1>
      <p class="text-white/70 text-lg leading-relaxed max-w-xl anim-2">Depuis 2003, ISI SUPTECH forme les meilleurs specialistes IT d'Afrique de l'Ouest. Plus de 5000 laureats dans 18 pays. Une institution de reference.</p>
    </div>
    <div class="grid grid-cols-2 gap-4 flex-shrink-0 w-full lg:w-80">
      <div class="bg-white/10 border border-white/15 rounded-2xl p-5 text-center"><div class="font-black text-gold text-4xl">22</div><div class="text-white/60 text-xs mt-1">Annees d'existence</div></div>
      <div class="bg-white/10 border border-white/15 rounded-2xl p-5 text-center"><div class="font-black text-gold text-4xl">5k+</div><div class="text-white/60 text-xs mt-1">Laureats diplomes</div></div>
      <div class="bg-white/10 border border-white/15 rounded-2xl p-5 text-center"><div class="font-black text-gold text-4xl">18</div><div class="text-white/60 text-xs mt-1">Pays representes</div></div>
      <div class="bg-white/10 border border-white/15 rounded-2xl p-5 text-center"><div class="font-black text-gold text-4xl">85+</div><div class="text-white/60 text-xs mt-1">Enseignants experts</div></div>
    </div>
  </div>
</section>

<!-- MISSION & VALEURS -->
<section class="max-w-7xl mx-auto px-6 py-16">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
    <div>
      <h2 class="font-display font-black text-4xl text-gray-900 mb-5">Notre Mission</h2>
      <p class="text-slate-600 text-lg leading-relaxed mb-5">ISI SUPTECH a pour mission de former des professionnels de haut niveau, capables de concevoir, deployer et gerer les systemes d'information et les infrastructures technologiques qui soutiennent le developpement economique de l'Afrique.</p>
      <p class="text-slate-600 leading-relaxed">Nous croyons que l'education technologique de qualite est le levier le plus puissant pour la transformation numerique du continent. Chaque etudiant forme est un agent de changement potentiel.</p>
    </div>
    <div class="relative">
      <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=700&q=70" class="rounded-2xl shadow-xl w-full h-72 object-cover" alt="">
      <div class="absolute -bottom-5 -left-5 bg-primary rounded-xl p-4 shadow-xl">
        <div class="font-black text-gold text-3xl">N°1</div>
        <div class="text-white/70 text-xs">Ecole IT en Cote d'Ivoire</div>
      </div>
    </div>
  </div>

  <!-- Valeurs -->
  <h2 class="font-display font-black text-3xl text-gray-900 mb-8 text-center">Nos valeurs fondatrices</h2>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
    <div class="card-lift bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-center">
      <div class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg"><span class="material-symbols-outlined text-white text-2xl">workspace_premium</span></div>
      <h3 class="font-display font-bold text-gray-900 mb-2">Excellence</h3>
      <p class="text-slate-500 text-sm">Nous visons les plus hauts standards dans l'enseignement, la recherche et l'insertion professionnelle.</p>
    </div>
    <div class="card-lift bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-center">
      <div class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg"><span class="material-symbols-outlined text-white text-2xl">lightbulb</span></div>
      <h3 class="font-display font-bold text-gray-900 mb-2">Innovation</h3>
      <p class="text-slate-500 text-sm">Nous encourageons la crativite, l'entrepreneuriat technologique et la culture de l'experimentation.</p>
    </div>
    <div class="card-lift bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-center">
      <div class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg"><span class="material-symbols-outlined text-white text-2xl">handshake</span></div>
      <h3 class="font-display font-bold text-gray-900 mb-2">Integrite</h3>
      <p class="text-slate-500 text-sm">L'honnetete intellectuelle, l'ethique professionnelle et le respect mutuel guident toutes nos actions.</p>
    </div>
    <div class="card-lift bg-white rounded-2xl border border-slate-100 shadow-sm p-6 text-center">
      <div class="w-14 h-14 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg"><span class="material-symbols-outlined text-white text-2xl">public</span></div>
      <h3 class="font-display font-bold text-gray-900 mb-2">Impact Africain</h3>
      <p class="text-slate-500 text-sm">Nous formons des talents qui contribuent au developpement numerique et economique de l'Afrique.</p>
    </div>
  </div>
</section>

<!-- TIMELINE HISTORIQUE -->
<section class="bg-primary-dark py-16">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="font-display font-black text-3xl text-white mb-2">Notre histoire</h2>
    <p class="text-white/60 mb-12">Deux decennies de croissance et d'excellence</p>
    <div class="relative max-w-2xl border-l-2 border-primary-mid pl-8 ml-4">
      <div class="timeline-item relative mb-10">
        <div class="font-black text-gold text-lg mb-1">2003</div>
        <h3 class="font-display font-bold text-white mb-2">Fondation de l'ISI</h3>
        <p class="text-white/60 text-sm">Creation de l'Institut Superieur d'Informatique a Abidjan avec 3 formations et 120 etudiants. Vision : former les specialistes IT dont l'Afrique a besoin.</p>
      </div>
      <div class="timeline-item relative mb-10">
        <div class="font-black text-gold text-lg mb-1">2008</div>
        <h3 class="font-display font-bold text-white mb-2">Accreditation nationale</h3>
        <p class="text-white/60 text-sm">Obtention de l'accreditation du Ministere de l'Enseignement Superieur. Lancement des premiers programmes de Licence reconnus par l'Etat.</p>
      </div>
      <div class="timeline-item relative mb-10">
        <div class="font-black text-gold text-lg mb-1">2013</div>
        <h3 class="font-display font-bold text-white mb-2">Lancement des Masters</h3>
        <p class="text-white/60 text-sm">Ouverture du programme Master RESI, qui deviendra le fleuron de l'institution. 1000eme etudiant diplome. Demenagement sur le campus actuel de Cocody.</p>
      </div>
      <div class="timeline-item relative mb-10">
        <div class="font-black text-gold text-lg mb-1">2018</div>
        <h3 class="font-display font-bold text-white mb-2">Partenariats internationaux</h3>
        <p class="text-white/60 text-sm">Conventions avec des universites francaises (ESIEA, ISEP) et canadiennes (UQAM). Programme d'echanges etudiants. Cisco Academy officielle.</p>
      </div>
      <div class="timeline-item relative">
        <div class="font-black text-gold text-lg mb-1">2025</div>
        <h3 class="font-display font-bold text-white mb-2">ISI SUPTECH 2.0</h3>
        <p class="text-white/60 text-sm">Nouveau nom, nouveau campus, nouveau laboratoire IA. 1200 etudiants, 12 programmes, 5000+ laureats dans 18 pays. Le meilleur reste a venir.</p>
      </div>
    </div>
  </div>
</section>

<!-- EQUIPE DIRIGEANTE -->
<section class="max-w-7xl mx-auto px-6 py-16">
  <h2 class="font-display font-black text-3xl text-gray-900 mb-2 text-center">Equipe de direction</h2>
  <p class="text-slate-500 text-center mb-10">Des leaders experts au service de votre reussite</p>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden text-center">
      <div class="h-48 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=70" class="w-full h-full object-cover object-top" alt="">
      </div>
      <div class="p-5">
        <h4 class="font-display font-bold text-gray-900">Prof. Kouadio N'Dri</h4>
        <div class="text-primary text-xs font-semibold mt-1 mb-2">Directeur General</div>
        <p class="text-slate-500 text-xs">PhD Informatique - Universite de Montpellier. 20 ans d'experience dans l'enseignement superieur technologique.</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden text-center">
      <div class="h-48 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=70" class="w-full h-full object-cover object-top" alt="">
      </div>
      <div class="p-5">
        <h4 class="font-display font-bold text-gray-900">Dr. Awa Sow</h4>
        <div class="text-primary text-xs font-semibold mt-1 mb-2">Directrice Pedagogique</div>
        <p class="text-slate-500 text-xs">PhD Systemes d'Information - ESCP. Ancienne DSI chez MTN Cote d'Ivoire. Specialiste en innovation pedagogique.</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden text-center">
      <div class="h-48 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=70" class="w-full h-full object-cover object-top" alt="">
      </div>
      <div class="p-5">
        <h4 class="font-display font-bold text-gray-900">M. Ibrahima Balde</h4>
        <div class="text-primary text-xs font-semibold mt-1 mb-2">Directeur des Etudes</div>
        <p class="text-slate-500 text-xs">Ingenieur INSA Lyon. Certifie Cisco CCIE, AWS Solutions Architect. Ex-consultant Senior chez Capgemini.</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden text-center">
      <div class="h-48 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&q=70" class="w-full h-full object-cover object-top" alt="">
      </div>
      <div class="p-5">
        <h4 class="font-display font-bold text-gray-900">Mme Fatou Diagne</h4>
        <div class="text-primary text-xs font-semibold mt-1 mb-2">Responsable Admissions</div>
        <p class="text-slate-500 text-xs">MBA Management - EMLYON. 10 ans dans l'orientation et l'accompagnement etudiant dans les ecoles d'excellence africaines.</p>
      </div>
    </div>
  </div>
</section>

<!-- PARTENAIRES -->
<section class="bg-white border-y border-slate-100 py-14">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="font-display font-bold text-xl text-gray-900 mb-2">Partenaires institutionnels & entreprises</h2>
    <p class="text-slate-500 text-sm mb-10">Ils font confiance a ISI SUPTECH pour leurs recrutements et projets</p>
    <div class="grid grid-cols-3 md:grid-cols-6 gap-4 items-center">
      <div class="bg-surface rounded-xl p-4 flex items-center justify-center h-16 grayscale hover:grayscale-0 transition-all"><div class="font-black text-primary text-lg">Cisco</div></div>
      <div class="bg-surface rounded-xl p-4 flex items-center justify-center h-16 grayscale hover:grayscale-0 transition-all"><div class="font-black text-orange-600 text-lg">AWS</div></div>
      <div class="bg-surface rounded-xl p-4 flex items-center justify-center h-16 grayscale hover:grayscale-0 transition-all"><div class="font-black text-blue-600 text-lg">MTN</div></div>
      <div class="bg-surface rounded-xl p-4 flex items-center justify-center h-16 grayscale hover:grayscale-0 transition-all"><div class="font-black text-red-600 text-lg">Orange</div></div>
      <div class="bg-surface rounded-xl p-4 flex items-center justify-center h-16 grayscale hover:grayscale-0 transition-all"><div class="font-black text-green-700 text-lg">Microsoft</div></div>
      <div class="bg-surface rounded-xl p-4 flex items-center justify-center h-16 grayscale hover:grayscale-0 transition-all"><div class="font-black text-slate-700 text-lg">IBM</div></div>
    </div>
  </div>
</section>

<?php
get_footer();
?>
