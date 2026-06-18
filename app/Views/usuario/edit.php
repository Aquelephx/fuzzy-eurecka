<h2>Editar Usuário</h2>

<?= form_open('usuarioController/atualizar') ?>

    <input type="hidden" name="cpf" value="<?= $usuario['cpf'] ?>">

    <label>Nome:</label>
    <input 
        type="text" 
        name="nome"
        value="<?= $usuario['nome'] ?>"
    >
<br>
    <label>CPF</label>
    <input 
        type="number" 
        name="cpf"
        value="<?= $usuario['cpf'] ?>"
    >
<br>
    <label>Email:</label>
    <input 
        type="email" 
        name="email"
        value="<?= $usuario['email'] ?>"
    >
<br>
    <label>Telefone:</label>
    <input 
        type="number" 
        name="telefone"
        value="<?= $usuario['telefone'] ?>"
    >
<br>    
    <label>Endereço:</label>
    <input 
        type="text" 
        name="endereco"
        value="<?= $usuario['endereco'] ?>"
    >
<br>   
    <label>Número da casa:</label>
    <input 
        type="number" 
        name="numero"
        value="<?= $usuario['numero'] ?>"
    >
<br>
    <label>Bairro:</label>
    <input 
        type="text" 
        name="bairro"
        value="<?= $usuario['bairro'] ?>"
    >
<br>
    <label>Cidade:</label>
    <input 
        type="text" 
        name="cidade"
        value="<?= $usuario['cidade'] ?>"
    >
<br>
    <label>UF:</label>
    <input 
        type="text" 
        name="uf"
        value="<?= $usuario['uf'] ?>"
    >
<br>
    <label>Data de Nascimento:</label>
    <input 
        type="date" 
        name="data_nascimento"
        value="<?= $usuario['data_nascimento'] ?>"
    >
<br>
    <label>Tipo Usuário:</label>
    <label>Tipo Usuário:</label>

<select name="id_tipo_usuario">

    <?php foreach($tipousuario as $t) : ?>

        <option 
            value="<?=$t['id']?>"

            <?=($usuario['id_tipo_usuario'] == $t['id']) ? 'selected' : ''?>
        >
            <?=$t['nome']?>
        </option>

    <?php endforeach ?>

</select>
<br>
    <button type="submit">
        Atualizar
    </button>

<?= form_close() ?>