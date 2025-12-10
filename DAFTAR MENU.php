<style>
    body {
        /* Background mirip gambar (orange → pink lembut) */
        background: linear-gradient(to bottom, #ffd7a8, #ffb6c1);
        font-family: 'Segoe UI', sans-serif;
    }

    .product-section {
        background: linear-gradient(to bottom, #ffd7a8, #ffb6c1);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .card {
        border: none;
        border-radius: 15px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: linear-gradient(to bottom, #ffd7a8, #ffb6c1);
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .card-img-top {
        height: 180px;
        object-fit: cover;
        border-radius: 12px;
    }

    .desc-box {
        background: #ffd7bf;
        border-radius: 10px;
        padding: 10px;
        font-size: 13px;
        text-align: justify;   /* ✅ RATA KANAN - KIRI */
    }

    /* ==== STYLE JUDUL DAFTAR MENU ==== */
    .menu-title {
        text-align: center;
        font-weight: bold;
        font-size: 32px;
        background: linear-gradient(to right, #ff7e5f, #ff3f8e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 1px 1px 5px rgba(0,0,0,0.15);
        margin-bottom: 30px;
    }
</style>


<div class="container mt-4 product-section">
   <h2 class="menu-title">🛒 Daftar Menu</h2>
    </h2>

    <div class="row row-cols-1 row-cols-md-5 g-4">

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/naga.png" class="card-img-top" alt="Jus Naga">
                <h5 class="mt-2">JUS BUAH NAGA</h5>
                <div class="desc-box mt-2">
                    Rasa manis alami dengan kesegaran eksotis dalam setiap tegukan.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/semangka.png" class="card-img-top" alt="Jus Semangka">
                <h5 class="mt-2">JUS SEMANGKA</h5>
                <div class="desc-box mt-2">
                    Segar, ringan, dan penuh cairan alami yang menyegarkan tenggorokan.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/kiwi.png" class="card-img-top" alt="Jus Kiwi">
                <h5 class="mt-2">JUS BUAH KIWI</h5>
                <div class="desc-box mt-2">
                    Perpaduan asam-manis unik dengan kandungan vitamin C tinggi.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/nanas.png" class="card-img-top" alt="Jus Nanas">
                <h5 class="mt-2">JUS BUAH NANAS</h5>
                <div class="desc-box mt-2">
                    Manis-asam yang menyegarkan dari nanas segar pilihan.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/alpukat.png" class="card-img-top" alt="Jus Alpukat">
                <h5 class="mt-2">JUS ALPUKAT</h5>
                <div class="desc-box mt-2">
                    Tekstur creamy yang lembut dan kaya nutrisi.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/apel.png" class="card-img-top" alt="Jus Apel">
                <h5 class="mt-2">JUS APEL</h5>
                <div class="desc-box mt-2">
                    Rasa manis alami yang segar dari apel berkualitas.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/melon.png" class="card-img-top" alt="Jus Melon">
                <h5 class="mt-2">JUS MELON</h5>
                <div class="desc-box mt-2">
                    Rasa lembut dan manis yang menenangkan.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/pisang.png" class="card-img-top" alt="Jus Pisang">
                <h5 class="mt-2">JUS PISANG</h5>
                <div class="desc-box mt-2">
                    Tekstur halus dan rasa manis alami yang menyehatkan.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/strowberry.png" class="card-img-top" alt="Jus Strawberry">
                <h5 class="mt-2">JUS STRAWBERRY</h5>
                <div class="desc-box mt-2">
                    Segar, manis, dan sedikit asam yang menyenangkan.
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card p-2 text-center">
                <img src="assets/jeruk.png" class="card-img-top" alt="Jus Jeruk">
                <h5 class="mt-2">JUS JERUK</h5>
                <div class="desc-box mt-2">
                    Rasa segar alami yang menyempurnakan setiap tegukan.
                </div>
            </div>
        </div>

    </div>
</div>
