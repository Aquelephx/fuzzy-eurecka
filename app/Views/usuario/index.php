```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuário</title>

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
            max-width: 1200px;
            margin: 40px auto;
        }

        .oi{
            color: #a67dfe;
            margin-right: 10px;
        }

        .tabela{
            max-width: 1200px;
            margin: 40px auto;
            overflow-x: auto;
        }

        .cadastrar{
            max-width: 1200px;
            margin: 40px auto;
        }

        .bagulho{
            max-width: 1200px;
            margin: 40px auto;
        }

        input,
        select{
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<?= view('menu') ?>

<div class="bagulho">
    <h2 class="display-3 fw-bold text-uppercase"
        style="color:rgb(111, 44, 243)">
        Usuário
    </h2>
</div>

<hr>

<h3>Novo Usuário</h3>

<div class="cadastrar">

<?= form_open('UsuarioController/salvar') ?>

    <p>
        <label class="oi">Nome:</label>
        <input type="text" name="nome">
    </p>

    <p>
        <label class="oi">CPF:</label>
        <input type="text" name="cpf">
    </p>

    <p>
        <label class="oi">Email:</label>
        <input type="email" name="email">
    </p>

    <p>
        <label class="oi">Telefone:</label>
        <input type="text" name="telefone">
    </p>

    <p>
        <label class="oi">Endereço:</label>
        <input type="text" name="endereco">
    </p>

    <p>
        <label class="oi">Número:</label>
        <input type="number" name="numero">
    </p>

    <p>
        <label class="oi">Bairro:</label>
        <input type="text" name="bairro">
    </p>

    <p>
        <label class="oi">Cidade:</label>
        <input type="text" name="cidade">
    </p>

    <p>
        <label class="oi">UF:</label>
        <input type="text" name="uf">
    </p>

    <p>
        <label class="oi">Data de Nascimento:</label>
        <input type="date" name="data_nascimento">
    </p>

    <p>
        <label class="oi">Tipo Usuário:</label>

        <select name="tipousuario">
            <option selected>Selecione...</option>

            <?php foreach($tipousuario as $t): ?>
                <option value="<?= $t['id'] ?>">
                    <?= $t['nome'] ?>
                </option>
            <?php endforeach ?>
        </select>
    </p>

    <p>
        <button type="submit" id="a">
            Cadastrar
        </button>
    </p>

<?= form_close() ?>

</div>

<h3>Usuários</h3>

<div class="tabela">
<table>
    <tr>
        <td>CPF</td>
        <td>NOME</td>
        <td>EMAIL</td>
        <td>TELEFONE</td>
        <td>ENDEREÇO</td>
        <td>NÚMERO</td>
        <td>BAIRRO</td>
        <td>CIDADE</td>
        <td>UF</td>
        <td>DATA NASCIMENTO</td>
        <td>TIPO USUÁRIO</td>
    </tr>

    <?php foreach($usuario as $u): ?>
    <tr>

        <td><?= $u['cpf'] ?></td>

        <td>
            <?= anchor(
                'UsuarioController/editar/'.$u['cpf'],
                $u['nome']
            ) ?>
        </td>

        <td><?= $u['email'] ?></td>
        <td><?= $u['telefone'] ?></td>
        <td><?= $u['endereco'] ?></td>
        <td><?= $u['numero'] ?></td>
        <td><?= $u['bairro'] ?></td>
        <td><?= $u['cidade'] ?></td>
        <td><?= $u['uf'] ?></td>
        <td><?= $u['data_nascimento'] ?></td>
        <td><?= $u['id_tipo_usuario'] ?></td>

    </tr>
    <?php endforeach ?>
</table>
</div>

</body>
</html>
```
