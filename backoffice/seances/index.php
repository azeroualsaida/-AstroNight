<?php
session_start();




require __DIR__ . '/../../config/database.php';
// echo __DIR__ ;
// require  __DIR__ . '/../backoffice/seances/index.php';
$stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC');

$seances = $stmt->fetchAll();

// echo '<pre>';
// print_r($seances);
// echo '</pre>';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AstroNight | Explore the Universe</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        night: '#080D18',
                        card: '#111C2D',
                        gold: '#D6B875',
                        muted: '#A5ADBB'
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                        display: ['Playfair Display', 'serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-night text-white font-sans">

    <!-- NAVBAR -->
    <header class="border-b border-white/10 bg-night/95">
        <nav class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center">

            <a href="index.html" class="text-2xl font-display text-gold">
                ✦ AstroNight
            </a>

            <div class="hidden md:flex items-center gap-10 text-sm text-muted">
                <a href="index.html" class="text-gold">Accueil</a>
                <a href="#sessions" class="hover:text-gold">Nos séances</a>
                <a href="#about" class="hover:text-gold">À propos</a>
                <a href="#contact" class="hover:text-gold">Contact</a>
            </div>

            <a href="#sessions"
               class="bg-gold text-night font-semibold px-6 py-3 rounded-full hover:bg-white transition">
                Réserver une séance
            </a>
            
            <form action="login.php" method="POST">
     <button type="submit"
        class="bg-gold text-night font-semibold px-6 py-3 rounded-full hover:bg-white transition">
        Logout
     </button>
     </form>
        </nav>
    </header>


    <!-- HERO -->
    <section class="relative min-h-[650px] flex items-center">

        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1462331940025-496dfbfc7564?w=2000"
                alt="Galaxie et espace"
                class="w-full h-full object-cover opacity-40"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-night via-night/80 to-transparent"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-8 py-24 w-full">

            <p class="text-gold tracking-[5px] uppercase text-sm mb-8">
                Explorez l'infini
            </p>

            <h1 class="font-display text-5xl md:text-7xl max-w-3xl leading-tight mb-8">
                Le ciel n'a jamais été aussi
                <span class="text-gold italic">proche.</span>
            </h1>

            <p class="text-muted max-w-xl text-lg leading-8 mb-10">
                Découvrez les merveilles de l'univers à travers
                des expériences astronomiques uniques.
                Observez, apprenez et explorez les mystères du cosmos.
            </p>

            <div class="flex flex-wrap gap-4">

                <a href="#sessions"
                   class="bg-gold text-night px-8 py-4 rounded-full font-semibold hover:bg-white transition">
                    Explorer les séances →
                </a>

                <a href="#about"
                   class="border border-white/30 px-8 py-4 rounded-full hover:border-gold hover:text-gold transition">
                    En savoir plus
                </a>

            </div>

        </div>
    </section>


    <!-- INTRO -->
    <section id="about" class="max-w-7xl mx-auto px-8 py-24 text-center">

        <p class="text-gold uppercase tracking-[4px] text-xs mb-5">
            Notre univers
        </p>

        <h2 class="font-display text-4xl md:text-5xl mb-6">
            Une expérience au-delà des étoiles
        </h2>

        <p class="text-muted max-w-2xl mx-auto leading-8">
            AstroNight vous invite à vivre des moments exceptionnels
            sous le ciel étoilé. Participez à des séances adaptées
            à tous les niveaux et partagez votre passion pour l'astronomie.
        </p>

    </section>


    <!-- SESSIONS -->
    <section id="sessions" class="bg-[#0C1422] py-24">

        <div class="max-w-7xl mx-auto px-8">

            <div class="flex justify-between items-end mb-12">

                <div>
                    <p class="text-gold uppercase tracking-[4px] text-xs mb-4">
                        Découvrez nos activités
                    </p>

                    <h2 class="font-display text-4xl">
                        Nos prochaines séances
                    </h2>
                </div>

                <a href="programme.html"
                   class="hidden md:block text-gold hover:text-white transition">
                    Voir toutes les séances →
                </a>

            </div>


            <!-- FILTERS -->
            <div class="grid md:grid-cols-3 gap-4 mb-12">

                <input
                    type="search"
                    placeholder="Rechercher une séance..."
                    class="bg-card border border-white/10 rounded-xl px-5 py-4 outline-none focus:border-gold"
                >

                <select class="bg-card border border-white/10 rounded-xl px-5 py-4 outline-none">
                    <option>Tous les types d'activités</option>
                    <option>Observation</option>
                    <option>Atelier</option>
                    <option>Conférence</option>
                </select>

                <select class="bg-card border border-white/10 rounded-xl px-5 py-4 outline-none">
                    <option>Tous les niveaux</option>
                    <option>Débutant</option>
                    <option>Intermédiaire</option>
                    <option>Avancé</option>
                </select>

            </div>
            <!-- CARD 1 --> 
             <?php if ($flash): ?>
                <p class="message"><?= htmlspecialchars($flash) ?></p>
                <?php endif; ?>
                
                <a href="create.php">+ Ajouter une séance</a>
                
                <?php if (empty($seances)): ?>
                    <p>Aucune séance pour le moment.</p>
                    <?php else: ?>
                 
                <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($seances as $s): ?>
                    <article class="bg-card rounded-2xl overflow-hidden border border-white/10 group">

                    <div class="h-64 overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?w=900" 
                            alt="Observation du ciel"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-7">

                        <p class="text-gold text-xs uppercase tracking-widest mb-4">
                            <?= htmlspecialchars($s['titre']) ?>
                        </p>

                        <h3 class="font-display text-2xl mb-4">
                            <?= htmlspecialchars($s['description']) ?>
                        </h3>

                        <p class="text-muted text-sm leading-7 mb-6">
                           <?= htmlspecialchars($s['description']) ?>
                        </p>

                        <div class="space-y-3 text-sm text-muted border-t border-white/10 pt-5">

                           <?= htmlspecialchars($s['date_seance']) ?>
                            <p class="text-gold font-semibold"><?= htmlspecialchars($s['prix']) ?> DH / personne</p>

                        </div>

                        <a href="details.html"
                           class="block text-center border border-gold text-gold rounded-full py-3 mt-7 hover:bg-gold hover:text-night transition">
                            Découvrir la séance
                        </a>

                    </div>
                </article>
                <?php endforeach; ?>
                <?php endif; ?>


            </div>

        </div>
    </section>
    <section class="max-w-7xl mx-auto px-8 py-24 text-center">

        <p class="text-gold uppercase tracking-[4px] text-xs mb-5">
            Votre aventure commence ici
        </p>

        <h2 class="font-display text-4xl md:text-5xl mb-7">
            Prêt à explorer l'univers ?
        </h2>

        <p class="text-muted mb-10">
            Réservez votre prochaine expérience astronomique.
        </p>

        <a href="programme.html"
           class="inline-block bg-gold text-night px-10 py-4 rounded-full font-semibold hover:bg-white transition">
            Découvrir les programmes →
        </a>

    </section>


    <!-- FOOTER -->
    <footer id="contact" class="border-t border-white/10 bg-[#060A12]">

        <div class="max-w-7xl mx-auto px-8 py-10 flex flex-col md:flex-row justify-between gap-6">

            <div>
                <h2 class="font-display text-2xl text-gold mb-3">
                    ✦ AstroNight
                </h2>

                <p class="text-muted text-sm">
                    Explorez l'univers, une étoile à la fois.
                </p>
            </div>

            <div class="text-muted text-sm">
                <p>Accueil · Séances · À propos · Contact</p>
                <p class="mt-4">© 2026 AstroNight. Tous droits réservés.</p>
            </div>

        </div>

    </footer>

</body>
</html>


