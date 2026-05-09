<?php
$title = "Accueil - CAN 2025";
include 'include/header.php';
?>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scaleIn {
        from {
            transform: scale(0.95);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* Hero Section */
    .hero {
        background-image: url('assets/images/can-background.jpg');
        background-size: cover;
        background-position: center;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        position: relative;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
    }

    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        padding: 0 20px;
        animation: fadeInUp 1s ease-out;
    }

    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .hero p {
        font-size: 1.5rem;
        margin-bottom: 2rem;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .btn {
        display: inline-block;
        padding: 15px 30px;
        background: #006633;
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-size: 1.1rem;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
        background: #004d26;
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(0, 0, 0, 0.3);
    }

    /* About Section */
    .about-section {
        padding: 5rem 0;
        background: #f9f9f9;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .about-section h2 {
        font-size: 2.5rem;
        color: #006633;
        margin-bottom: 3rem;
        position: relative;
        display: inline-block;
    }

    .about-section h2::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: #FFD700;
    }

    .about-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .about-card {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s;
        text-align: center;
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.6s forwards;
    }

    .about-card:nth-child(1) {
        animation-delay: 0.2s;
    }

    .about-card:nth-child(2) {
        animation-delay: 0.4s;
    }

    .about-card:nth-child(3) {
        animation-delay: 0.6s;
    }

    .about-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .about-card img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 1.5rem;
        transition: transform 0.3s;
    }

    .about-card:hover img {
        transform: scale(1.1);
    }

    .about-card h3 {
        color: #006633;
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    /* Services Section */
    .services-section {
        padding: 5rem 0;
        background: white;
    }

    .services-section h2 {
        font-size: 2.5rem;
        color: #006633;
        margin-bottom: 3rem;
        text-align: center;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .service-card {
        background: #f9f9f9;
        padding: 2rem;
        border-radius: 10px;
        text-align: center;
        transition: all 0.3s;
        opacity: 0;
        transform: scale(0.95);
        animation: scaleIn 0.6s forwards;
    }

    .service-card:nth-child(1) {
        animation-delay: 0.2s;
    }

    .service-card:nth-child(2) {
        animation-delay: 0.4s;
    }

    .service-card:nth-child(3) {
        animation-delay: 0.6s;
    }

    .service-card:hover {
        background: #006633;
        color: white;
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 30px rgba(0, 102, 51, 0.2);
    }

    .service-card:hover i,
    .service-card:hover h3 {
        color: white;
    }

    .service-card i {
        font-size: 3rem;
        color: #006633;
        margin-bottom: 1.5rem;
        transition: all 0.3s;
    }

    .service-card h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
        color: #333;
        transition: all 0.3s;
    }

    /* Contact Section */
    .contact-section {
        padding: 5rem 0;
        background: #f9f9f9;
    }

    .contact-section h2 {
        font-size: 2.5rem;
        color: #006633;
        margin-bottom: 3rem;
        text-align: center;
    }

    .contact-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 3rem;
        max-width: 1000px;
        margin: 0 auto;
    }

    .contact-info {
        animation: fadeInLeft 0.6s ease-out;
    }

    .contact-form {
        animation: fadeInRight 0.6s ease-out;
    }

    @keyframes fadeInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .contact-info h3 {
        color: #006633;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }

    .contact-info p {
        margin-bottom: 2rem;
        font-size: 1.1rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #006633;
        box-shadow: 0 0 0 3px rgba(0, 102, 51, 0.1);
        outline: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1.2rem;
        }
    }
</style>

<div class="home-page">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>CAN 2025 au Maroc</h1>
            <p>Découvrez tous les services médicaux pour la Coupe d'Afrique des Nations</p>
            <a href="villes.php" class="btn">Accéder aux services</a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <h2>À propos de la CAN 2025</h2>
            <div class="about-grid">
                <div class="about-card">
                    <img src="images/trophy-icon.png" alt="Trophée" class="animate__animated animate__pulse animate__infinite">
                    <h3>Compétition</h3>
                    <p>La 35ème édition de la Coupe d'Afrique des Nations se déroulera du 15 juin au 15 juillet 2025.</p>
                </div>
                <div class="about-card">
                    <img src="images/can-bg.png" alt="Stade">
                    <h3>Stades</h3>
                    <p>6 villes marocaines accueilleront les matchs dans des stades modernes.</p>
                </div>
                <div class="about-card">
                    <img src="images/stadium-icon.png" alt="Équipes">
                    <h3>Équipes</h3>
                    <p>24 sélections africaines s'affronteront pour remporter le trophée.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="services-section">
        <div class="container">
            <h2>Nos Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-hospital"></i>
                    <h3>Hôpitaux</h3>
                    <p>Trouvez les centres hospitaliers près de vous</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-prescription-bottle-alt"></i>
                    <h3>Pharmacies</h3>
                    <p>Pharmacies de garde disponibles 24h/24</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-phone-alt"></i>
                    <h3>Urgences</h3>
                    <p>Numéros d'urgence essentiels</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <h2>Contactez-nous</h2>
            <div class="contact-content">
                <div class="contact-info">

                    <h3>Email</h3>
                    <p><b>contactcan2025@gmail.ma</b></p>
                </div>
                <div class="contact-form">
                    <form action="send_contact.php" method="post">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Votre email" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Votre message" required></textarea>
                        </div>
                        <button type="submit" class="btn">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'include/footer.php'; ?>