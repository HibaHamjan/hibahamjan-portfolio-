<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion de données | Hiba Hamjan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #212529;
        }

        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .navbar-brand {
            font-weight: bold;
            color: #6c63ff !important;
        }

        .module-header {
            background: linear-gradient(135deg, #f8f9fa, #eeeaff);
            padding: 80px 0;
            text-align: center;
        }

        .module-header h1 {
            font-weight: bold;
            color: #6c63ff;
        }

        .module-header p {
            color: #666;
        }

        section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-weight: bold;
        }

        .section-title span {
            color: #6c63ff;
        }

        .work-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.07);
            transition: 0.3s;
            border-left: 4px solid #6c63ff;
        }

        .work-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 25px rgba(108,99,255,0.18);
        }

        .work-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background-color: #eeeaff;
            color: #6c63ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .work-card h5 {
            font-weight: bold;
        }

        .work-card a {
            text-decoration: none;
            color: #212529;
        }

        .work-card a:hover {
            color: #6c63ff;
        }

        .work-card p {
            color: #777;
            margin-bottom: 0;
        }

        .back-btn {
            color: #6c63ff;
            text-decoration: none;
            font-weight: bold;
        }

        .back-btn:hover {
            color: #554de0;
        }

        footer {
            background-color: #212529;
            color: white;
            padding: 25px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/api/index.php">
                <i class="fa-solid fa-code"></i> Hiba
            </a>
        </div>
    </nav>

    <!-- Header -->
    <section class="module-header">
        <div class="container">
            <h1>Gestion de donnés </h1>
           
        </div>
    </section>

    <!-- SECTION 1: UML -->
    <section>
        <div class="container">
            <div class="section-title">
                <h2>Partie <span>Base de donnés relationéles (SQL)</span></h2>
                <p>Analyse et modélisation des systèmes</p>
            </div>

            <!-- Travaux Dirigés (TD 1 à 5) -->
            <h4 class="mb-4 text-secondary">Travaux Dirigés</h4>
           
            

            <!-- Ateliers (1 à 3) -->
            <h4 class="mb-4 text-secondary">Ateliers</h4>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/atelier1m203.docx">Atelier 01</a></h5>
                        <p>Conception Atelier 1.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/atelier2.docx">Atelier 02</a></h5>
                        <p>Conception Atelier 2.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/at3m203.docx">Atelier 03</a></h5>
                        <p>Conception Atelier 3.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/at4m203.docx">Atelier 04</a></h5>
                        <p>Conception Atelier 4.</p>
                    </div>
                </div>
                 <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/at5m203.docx">Atelier 05</a></h5>
                        <p>Conception Atelier 5.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/at6m203.docx">Atelier 06</a></h5>
                        <p>Conception Atelier 6.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/at7m203.docx">Atelier 07</a></h5>
                        <p>Conception Atelier 7.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/AT8M203.docx">EFF</a></h5>
                        <p>Conception Examen Fin Formation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: FIGMA -->
    <section class="bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Partie <span>Base de données no SQL (Mongo DB)</span></h2>
                <p>not only sql</p>
            </div>

            <div class="row g-4">
                <!-- Atelier 1 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/at1mng.docx">Atelier 1</a></h5>
                        <p>Appliquer des recherches avec find, des filtres et des projections dans MongoDB</p>
                        
                    </div>
                </div>

                <!-- Atelier 2 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/at2nosql203.docx">Atelier 2</a></h5>
                        <p>Conception de maquettes High-Fidelity.</p>
                    </div>
                </div>

                <!-- Atelier 3 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/Atelier 3 MongoDB.docx">Atelier 3</a></h5>
                        <p>Prototypage interactif et composants.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/Atelier 3 MongoDB.docx">Atelier 4</a></h5>
                        <p>Prototypage interactif et composants.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/Atelier 3 MongoDB.docx">Atelier 5</a></h5>
                        <p>Prototypage interactif et composants.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/Rapport_Atelier6_MongoDB_Tkinter.pdf">Atelier 6</a></h5>
                        <p>Prototypage interactif et composants.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/images/eff203.jpeg">EFF</a></h5>
                        <p>Prototypage interactif et composants.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Retour -->
    <div class="container text-center py-5">
        <a href="/api/index.php" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Retour aux modules
        </a>
    </div>

    <!-- Footer -->
    <footer>
        © 2026 Hiba Hamjan — Portfolio Développeuse Full Stack
    </footer>

</body>

</html>