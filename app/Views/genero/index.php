```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gênero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #181818;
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

        tr td a{
            color: #a67dfe;
            text-decoration: none;
        }

        tr td a:hover{
            color: white;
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

        .tabela{
            max-width: 800px;
            margin: 40px auto;
        }

        .cadastrar{
            max-width: 800px;
            margin: 40px auto;
        }

        .bagulho{
            max-width: 800px;
            margin: 40px auto;
        }
    </style>
</head>
<body>

<?= view('menu') ?>

<div class="bagulho">
    <h2 class="display-3 fw-bold text-uppercase" style="color:rgb(111, 44, 243)">
    Gênero
</h2>
</div>

<hr>

<h3>Novo Gênero</h3>

<div class="cadastrar">
    <?= form_open('GeneroController/salvar') ?>

        <label class="oi">Nome: </label>
        <input type="text" name="nome">

        <button type="submit" id="a">
            Cadastrar
        </button>

    <?= form_close() ?>
</div>

<h3>Gêneros</h3>

<div class="tabela">
    <table>
        <tr>
            <td>ID</td>
            <td>NOME</td>
        </tr>

        <?php foreach($generos as $g) : ?>
            <tr>
                <td><?= $g['id'] ?></td>
                <td>
                    <?= anchor(
                        'GeneroController/editar/'.$g['id'],
                        $g['nome']
                    ) ?>
                </td>
            </tr>
        <?php endforeach ?>
    </table>
</div>

</body>
</html>
```
