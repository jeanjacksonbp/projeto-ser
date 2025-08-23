<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Projeto SER</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f9fc;
            font-family: 'Open Sans', sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
            color: #1f4e79 !important;
        }
        .card {
            border-radius: 10px;
        }
        .card-header {
            background-color: #0077cc;
            color: white;
            font-weight: 600;
        }
        .welcome {
            color: #1f4e79;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Projeto SER</a>
            <div class="d-flex">
                <span class="navbar-text me-3">Bem-vindo, <?php echo $_SESSION['usuario']; ?></span>
                <a href="index.php?url=login" class="btn btn-outline-secondary btn-sm">Sair</a>
            </div>
        </div>
    </nav>

    <!-- Conteúdo principal -->
    <div class="container">
        <h3 class="welcome mb-4">Dashboard de Implantação</h3>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">Etapa 1</div>
                    <div class="card-body">
                        <p><strong>DRE e Estágio Financeiro</strong></p>
                        <p class="text-muted">Análise do DRE oculto e visível para avaliar a situação atual.</p>
                        <a href="#" class="btn btn-primary btn-sm">Acessar</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">Etapa 2</div>
                    <div class="card-body">
                        <p><strong>Matriz de Percepção de Mercado</strong></p>
                        <p class="text-muted">Avaliação do grau de competitividade percebido.</p>
                        <a href="#" class="btn btn-primary btn-sm">Acessar</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header">Etapa 3</div>
                    <div class="card-body">
                        <p><strong>Diagnóstico de Competências</strong></p>
                        <p class="text-muted">Levantamento de carências e potenciais organizacionais.</p>
                        <a href="#" class="btn btn-primary btn-sm">Acessar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
