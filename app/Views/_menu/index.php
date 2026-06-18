<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background-color: #181818;
        }
        /* Alinha a logo e a navbar verticalmente e espalha os blocos */
        .main-header {
            display: flex;
            align-items: center;
            justify-content: space-between; 
            padding: 10px 20px;
            background-color: #6e2bf1; /* Colocado direto aqui para garantir o fundo */
        }

        /* Centraliza a navbar em relação ao espaço disponível */
        .navbar {
            flex-grow: 1;
            display: flex;
            justify-content: center;
        }

        /* Lista estilizada e responsiva */
        ul {
            display: flex;
            list-style: none;
            gap: 30px; 
            margin: 0;
            padding: 0;
        }

        .logo img {
            height: 50px; 
            width: auto;
            object-fit: contain;
            border-radius: 100px;
        }

        ul li a {
            color: black;
            text-decoration: none; 
            font-weight: 500;
        }

        ul li a:hover {
            color: white; 
        }
    </style>
</head>
<body>
    <header class="main-header">
        <!-- Esquerda -->
        <div class="logo">
            <img src="<?= base_url('livo.png') ?>" alt="Logo">
        </div> 
        
        <!-- Centro -->
        <nav class="navbar">
            <ul>
                <?php foreach($lista as $item) : ?>
                    <li>
                        <?=anchor(
                            $item.'Controller/index',
                            $item
                        )?>
                    </li>
                <?php endforeach ?>
            </ul>
        </nav>

        <!-- Direita (Invisível, serve apenas para equilibrar o flexbox e manter o menu no centro) -->
        <div style="width: 50px;"></div>
    </header>

    <main class="container my-5 text-center">
    <h1 class="display-1 fw-bold text-uppercase" style="color:rgb(111, 44, 243)">Biblioteca</h1>
</main>
    
</body>
</html>
