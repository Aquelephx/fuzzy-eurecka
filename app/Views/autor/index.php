<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        #a{
            background-color: #6e2bf1;
            border-radius: 200px;
        }
        #a:hover{
            background-color: #a67dfe;
        }
        tr td{
            color: #a67dfe;
        }
        h3{
            color: #a67dfe;
            max-width: 800px;
            margin: 40px auto;
        }
        .oi{
            color: #a67dfe;
            max-width: 800px;
            margin: 40px auto;
        }

        .tabela {
            max-width: 800px;
            margin: 40px auto;
        }

        .cadastrar {
            max-width: 800px;
            margin: 40px auto;
        }
        
        .bagulho {
            max-width: 800px;
            margin: 40px auto;
        }
    </style>
</head>
<body>
<?= view('menu') ?>
    <div class="bagulho">
        <h2 class="display-3 fw-bold text-uppercase" style="color:rgb(111, 44, 243)">
    Autor
</h2>
    </div>
<hr>
<h3>Novo autor</h3>
<p>
    <div class="cadastrar">
        <?=form_open('AutorController/salvar')?>
            <label class="oi">Nome: </label>
            <input type="text" name='nome'>
            <button type='submit' id="a">Cadastrar</button>
        <?=form_close()?>
    </div>
</p>
<h3>Autores</h3>
<p>
    <div class="tabela">
    <table>
        <tr>
            <td>ID</td>
            <td>NOME</td>
        </tr>
        <?php foreach($autores as $a) : ?>
            <tr>
                <td><?=$a['id']?></td>
                <td>
                    <?=anchor(
                        'AutorController/editar/'.$a['id'],
                        $a['nome']
                    )?>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
    </div>
</p>
</body>
</html>

