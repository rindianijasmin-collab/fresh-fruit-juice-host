<!-- LINK ICON (WA, IG, FB) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .hero-section {
        background-image: url('assets/LB.jpg');
        background-size: cover;
        background-position: center;
        padding: 100px 20px;
        color: white;
        text-align: center;
        position: relative;
    }

    .overlay {
        background: rgba(0,0,0,0.5);
        position: absolute;
        inset: 0;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: auto;
    }

    .profile-img {
        width: 170px;
        height: 170px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        margin-bottom: 15px;
    }

    .content-box {
        background: rgba(255,255,255,0.15);
        padding: 25px;
        border-radius: 15px;
        backdrop-filter: blur(5px);
        margin-top: 25px;
        color: white;
        text-align: justify;
    }

    .contact-box {
        margin-top: 25px;
        background: #ffc0cb;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        font-weight: bold;
        color: #333;
    }

    .contact-row {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 10px;
        flex-wrap: wrap;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        color: #333;
        background: white;
        padding: 6px 10px;
        border-radius: 8px;
    }

    .contact-item i {
        color: #d63384;
    }
</style>

<div class="hero-section">
    <div class="overlay"></div>

    <div class="hero-content">

        <img src="assets/BG.jpg" alt="Foto" class="profile-img">

        <h1 class="fw-bold">Welcome!</h1>

        <p style="font-size:20px;font-weight:bold;">
            “Fresh Fruit Juice, Made Just for You!”
        </p>

        <div class="center">
            <b>
                Kesegaran buah asli dalam setiap tegukan!  
                Dibuat langsung dari buah pilihan  
                untuk menemani harimu  
                lebih sehat dan berenergi.
            </b>
        </div>

        <!-- KONTAK -->
        <div class="contact-box">
            <div>📞 HUBUNGI KAMI</div>

            <div class="contact-row">
                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i> 081356042300
                </div>
                <div class="contact-item">
                    <i class="fab fa-instagram"></i> @jus_segar
                </div>
                <div class="contact-item">
                    <i class="fab fa-facebook"></i> Jus Segar
                </div>
            </div>
        </div>

    </div>
</div>
