<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipo Usuário</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #181818;
        }

        #a{
            background-color: #6e2bf1;
            border-radius: 200px;
            color: white;
            border: none;
            padding: 5px 15px;
        }

        #a:hover{
            background-color: #a67dfe;
        }

        tr td{
            color: #a67dfe;
            padding: 5px 15px;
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
            margin-right: 10px;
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

        input{
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<?= view('menu') ?>

<div class="bagulho">
    <h2 class="display-3 fw-bold text-uppercase"
        style="color:rgb(111, 44, 243)">
        Tipo Usuário
    </h2>
</div>

<hr>

<h3>Novo Tipo de Usuário</h3>

<div class="cadastrar">

    <?= form_open('TipoUsuarioController/salvar') ?>

        <p>
            <label class="oi">Nome:</label>
            <input type="text" name="nome">
        </p>

        <p>
            <button type="submit" id="a">
                Cadastrar
            </button>
        </p>

    <?= form_close() ?>

</div>

<h3>Tipos de Usuário</h3>

<div class="tabela">
    <table>
        <tr>
            <td>ID</td>
            <td>NOME</td>
        </tr>

        <?php foreach($tipo_usuario as $t): ?>
            <tr>
                <td><?= $t['id'] ?></td>

                <td>
                    <?= anchor(
                        'TipoUsuarioController/editar/'.$t['id'],
                        $t['nome']
                    ) ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>