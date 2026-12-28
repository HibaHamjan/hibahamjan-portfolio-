<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title> Développement front-end avec React | Hiba Hamjan</title>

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
            <h1>recape js</h1>
            <p></p>
        </div>
    </section>

    <!-- SECTION 1: UML 
    <section>
        <div class="container">
            <div class="section-title">
                <h2>Partie <span>recape js</span></h2>
                <p></p>
            </div>

             Travaux Dirigés (TD 1 à 5) 
            <h4 class="mb-4 text-secondary">Ateliers</h4>
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-file-code"></i></div>
                        <h5><a href="/public/docs/Atelier1recapejs.docx">atelier 1</a></h5>
                        <p>TD 01.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-file-code"></i></div>
                        <h5><a href="public/docs/TD1 USECASE.mdj">TD 02</a></h5>
                        <p>TD 02 use case . </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-file-code"></i></div>
                        <h5><a href="public/docs/td employe.mdj">TD 03</a></h5>
                        <p>TD 03 use case employe.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-file-code"></i></div>
                        <h5><a href="public/docs/diagrame de sequance.mdj">TD 04</a></h5>
                        <p>TD 04 diagramme de sequence.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-file-code"></i></div>
                        <h5><a href="public/docs/ex developer.mdj">TD 05</a></h5>
                        <p>TD 05 developpeur.</p>
                    </div>
                </div>
            </div>

             Ateliers (1 à 3) -->
            <h4 class="mb-4 text-secondary">Ateliers</h4>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="/public/docs/Atelier1recapejs.docx">Atelier 01</a></h5>
                        <p></p>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="https://gitlab.com/HibaHamjan/atelier-2-pierre-feuille-ciseaux#">Atelier 02</a></h5>
                        <p></p>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h5><a href="https://gitlab.com/HibaHamjan/quran-karim#">Atelier 03</a></h5>
                        <p></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 2: FIGMA -->
    <section class="bg-light">
        <div class="container">
            <div class="section-title">
                <h2>Partie <span>react js</span></h2>
                
            </div>

            <div class="row g-4">
                <!-- Atelier 1 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/reactjs1.docx">Atelier 1</a></h5>
                        <a href="https://gitlab.com/HibaHamjan/fruityapp">fruityapp</p>
                    </div>
                </div>

                <!-- Atelier 2 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="https://gitlab.com/HibaHamjan/atelier2react">Atelier 2</a></h5>
                        <p></p>
                    </div>
                </div>
                 <!-- Atelier 3 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="https://gitlab.com/HibaHamjan/atelier3react#">Atelier 3</a></h5>
                        <p></p>
                    </div>
                </div>
                <!-- Atelier 4 Figma -->
                <div class="col-md-4">
                    <div class="work-card">
                        <div class="work-icon">
                            <i class="fa-brands fa-figma"></i>
                        </div>
                        <h5><a href="/public/docs/at4m204react.docx">Atelier 4</a></h5>
                        <a href="https://gitlab.com/HibaHamjan/atelier4react">Préférences utilisateur</a>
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