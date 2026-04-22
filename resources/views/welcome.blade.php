<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TurboCaixa ERP - Bem-vindo</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-bg: #0f172a;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f8f9fa;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--dark-bg) 0%, #1e293b 100%);
            color: white;
            padding: 100px 0;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }
        .navbar {
            background-color: rgba(15, 23, 42, 0.9) !important;
            backdrop-filter: blur(10px);
        }
        .card-feature {
            border: none;
            transition: transform 0.3s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .card-feature:hover {
            transform: translateY(-10px);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">
                <i class="bi bi-rocket-takeoff-fill me-2 text-primary"></i>TurboCaixa
            </a>
            <div class="d-flex gap-2">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Entrar</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Registrar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-bold mb-4">Gestão Inteligente para sua Empresa</h1>
                    <p class="lead mb-5 opacity-75">Controle de estoque, vendas, clientes e relatórios financeiros em uma única plataforma robusta e de alta performance.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 py-3 fw-bold">Começar Agora</a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold">Saiba Mais</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Features -->
    <section id="features" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Tudo o que você precisa em um só lugar</h2>
                <p class="text-muted">Módulos integrados para máxima eficiência operacional.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="card h-100 p-4 card-feature">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-3 mx-auto">
                            <i class="bi bi-cart-check fs-2"></i>
                        </div>
                        <h4 class="fw-bold">Vendas e Pedidos</h4>
                        <p class="text-muted">Fluxo completo de orçamentos a faturamentos com baixa automática.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card h-100 p-4 card-feature">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-3 mx-auto">
                            <i class="bi bi-box-seam fs-2"></i>
                        </div>
                        <h4 class="fw-bold">Estoque Inteligente</h4>
                        <p class="text-muted">Controle de SKUs, estoque mínimo e movimentações rastreadas.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card h-100 p-4 card-feature">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-inline-flex p-3 mb-3 mx-auto">
                            <i class="bi bi-graph-up fs-2"></i>
                        </div>
                        <h4 class="fw-bold">Relatórios & BI</h4>
                        <p class="text-muted">Exporte dados para PDF e Excel com gráficos dinâmicos de performance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container text-center">
            <p class="mb-2 fw-bold">TurboCaixa ERP</p>
            <p class="small opacity-50 mb-0">© 2026 TurboCaixa Soluções ERP LTDA. Todos os direitos reservados.</p>
            <div class="mt-3">
                <span class="badge bg-secondary">Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
                <span class="badge bg-secondary">PHP v{{ PHP_VERSION }}</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
