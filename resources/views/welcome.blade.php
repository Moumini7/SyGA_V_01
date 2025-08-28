<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur la plateforme ABF</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }
        .hero {
            background: url('images/burkina-hero.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(3px);
            z-index: 1;
        }
        .hero-content {
            z-index: 2;
        }
        .info-section {
            padding: 60px 20px;
        }
        .counter {
            font-size: 2rem;
            font-weight: bold;
        }
        .testimonial {
            font-style: italic;
        }


    </style>

        <!-- Font Awesome CDN à insérer dans <head> si non déjà présent -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .realisations-section {
        position: relative;
        background: url('{{ asset('images/section.jpeg') }}') no-repeat center center fixed;
        background-size: cover;
        padding: 60px 0;
        color: white;
        z-index: 1;
        overflow: hidden;
    }
    .realisations-section::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.6); /* Assombrissement à 60% */
        z-index: -1;
    }

        /* Animation au scroll */
    @keyframes fadeUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card.animate {
        animation: fadeUp 0.8s ease-out forwards;
        opacity: 0;
    }

    /* Zoom doux au survol de l’image */
    .card-img-top {
        transition: transform 0.4s ease;
    }

    .card:hover .card-img-top {
        transform: scale(1.05);
    }

    /* Ombre plus intense au survol */
    .card:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        transition: box-shadow 0.3s ease-in-out;
    }

/* Ajout d’un badge animé */
    .badge-formation {
        position: absolute;
        top: 10px;
        left: 10px;
        background: linear-gradient(to right, #28a745, #20c997);
        color: #fff;
        font-size: 0.75rem;
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: bold;
        animation: pulseBadge 1.5s infinite;
    }

    @keyframes pulseBadge {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.08);
        }
    }

    </style>

</head>
<body>
<!-- Section Hero SyGA -->
<section class="hero-section text-white d-flex align-items-center" style="min-height: 90vh; background: linear-gradient(rgba(0, 0, 0, 0.83), rgba(0,0,0,0.6)), url('{{ asset('images/bg-hero-syga.jpg') }}') center/cover no-repeat;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">Bienvenue sur <span class="text-warning">SyGA</span></h1>
        <p class="lead mt-3 animate__animated animate__fadeInUp animate__delay-1s">
            L’outil numérique pour <strong>renforcer les associations</strong>, <strong>documenter les succès</strong> et <strong>mobiliser les ressources locales</strong>.
        </p>
        <a href="{{ route('login') }}" class="btn btn-warning btn-lg mt-4 shadow animate__animated animate__zoomIn animate__delay-2s">
            CONNEXION
        </a>
    </div>
</section>


    <section class="info-section text-center bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <i class="fas fa-map-marked-alt fa-3x text-primary mb-3"></i>
                    <h4>Zones d'intervention</h4>
                    <p>Suivez les activités de l'ABF dans toutes les régions du Burkina Faso.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                    <h4>Partenariats locaux</h4>
                    <p>Collaboration avec des ONG, associations, autorités locales et partenaires internationaux.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <i class="fas fa-chalkboard-teacher fa-3x text-warning mb-3"></i>
                    <h4>Formations et ressources</h4>
                    <p>Accédez aux formations Change the Game Academy et développez vos compétences.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Carrousel des histoires de réussite -->
<!-- Carrousel stylisé des histoires de réussite -->
<section class="info-section py-5" style="background-color: #eef6fd;">

    <div class="container">
        <h2 class="text-center text-muted mb-4"> Histoires de réussite</h2>
        
        <div id="carouselStories" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($histoires as $index => $histoire)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-10 col-lg-8">
                                <div class="card border-0 shadow-sm p-4 bg-white rounded-4 animate__animated animate__fadeIn">
                                    <div class="d-flex flex-column align-items-center text-center">
                                        <i class="fas fa-quote-left fa-2x text-primary mb-3"></i>
                                        <p class="mb-3 font-italic text-muted">"{{ Str::limit($histoire->contenu, 250) }}"</p>
                                        <h6 class="mb-0">{{ $histoire->nom ?? 'Auteur inconnu' }}</h6>
                                        <small class="text-muted">{{ $histoire->fonction ?? '—' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselStories" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselStories" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </div>
</section>

    <!-- Compteurs -->
<!-- Section Réalisations -->
<section class="realisations-section text-white text-center">
    <div class="container">
        <h2 class="mb-5" style="font-weight: bold; font-size: 2.5rem;">RÉALISATIONS</h2>
        <div class="row">
            <div class="col-md-2 offset-md-1 mb-4">
                <div>
                    <i class="fas fa-layer-group fa-3x mb-2"></i>
                    <h3>3</h3>
                    <p>Programmes en cours d'exécution</p>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div>
                    <i class="fas fa-project-diagram fa-3x mb-2"></i>
                    <h3>1</h3>
                    <p>Un réseau Change the Game Academy</p>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div>
                    <i class="fas fa-users fa-3x mb-2"></i>
                    <h3>137+</h3>
                    <p>Organisations formées au Burkina</p>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div>
                    <i class="fas fa-globe-africa fa-3x mb-2"></i>
                    <h3>27+</h3>
                    <p>Organisations formées en Afrique Francophone</p>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div>
                    <i class="fas fa-hand-holding-heart fa-3x mb-2"></i>
                    <h3>14+</h3>
                    <p>Projets cofinancés et 13 en cours</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Section des formations et ressources -->
<section class="py-5" style="background-color: #f2f6fa;">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold text-primary">🎓 Formations & Ressources</h2>

        <div class="row g-4 justify-content-center">
            <!-- Formation 1 -->
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg h-100">
                    <img src="{{ asset('images/formation-mrl.png') }}"
                         class="card-img-top"
                         alt="Mobilisation de ressources locales"
                         style="max-height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Mobilisation de ressources locales</h5>
                        <p class="card-text text-muted">
                            Apprenez à mobiliser les ressources disponibles dans votre communauté pour financer vos initiatives durablement.
                        </p>
                        <a href="#" class="btn btn-primary mt-2">Découvrir la formation</a>
                    </div>
                </div>
            </div>

            <!-- Formation 2 -->
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-lg h-100">
                    <img src="{{ asset('images/formation-soutien.png') }}"
                         class="card-img-top"
                         alt="Mobilisation du soutien"
                         style="max-height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Mobilisation du soutien</h5>
                        <p class="card-text text-muted">
                            Découvrez comment obtenir l'appui de votre communauté, des leaders d’opinion et des décideurs pour faire avancer votre cause.
                        </p>
                        <a href="#" class="btn btn-primary mt-2">Découvrir la formation</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- Section des CA -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="mb-3">🎯 Vous aussi, agissez pour le changement</h2>
        <p class="lead mb-4">Rejoignez notre réseau d'acteurs locaux engagés pour un avenir meilleur.</p>
        <a href="" class="btn btn-light btn-lg mt-3">Nous contacter</a>
    </div>
</section>



    <!-- Pied de page -->
<footer class="p-4 bg-dark text-white d-flex justify-content-between align-items-center">
    <p class="mb-0">© {{ date('Y') }} ABF - Association Burkinabè de Fundraising</p>
    <p class="mb-0"> Powered by wansa corporate</p>
</footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            counter.innerText = '0';
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const speed = 100; // ajustable

                if (count < target) {
                    counter.innerText = Math.ceil(count + (target - count) / speed);
                    setTimeout(updateCount, 20);
                } else {
                    counter.innerText = target;
                }
            };
            updateCount();
        });
    });
</script>

</body>
</html>
