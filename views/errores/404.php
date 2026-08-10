<!-- 
    GlamStudio - Error 404 (No Encontrado)
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página No Encontrada - GlamStudio</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="<?= BASE_URL ?? '/glamour-studio' ?>/public/css/style.css">
    <style>
        .error-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
            background-color: var(--color-bg);
            padding: 2rem;
        }
        .error-code {
            font-size: 8rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1;
            margin-bottom: 1rem;
        }
        .error-icon {
            font-size: 4rem;
            color: var(--color-text-light);
            margin-bottom: 1rem;
        }
        .error-message {
            font-size: 1.5rem;
            color: var(--color-text);
            margin-bottom: 2rem;
            max-width: 500px;
        }
    </style>
</head>
<body>
    <div class="error-page">
        <i class='bx bx-search-alt error-icon'></i>
        <div class="error-code">404</div>
        <h1 class="error-message">Página No Encontrada</h1>
        <p class="error-message" style="font-size: 1.1rem;">Lo sentimos, la página que estás buscando no existe o ha sido movida.</p>
        <a href="<?= BASE_URL ?? '/glamour-studio' ?>" class="btn btn-primary">
            <i class='bx bx-home-alt'></i> Volver al Inicio
        </a>
    </div>
</body>
</html>
