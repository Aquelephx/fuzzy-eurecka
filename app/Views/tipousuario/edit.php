<h2>Editar Tipo de Usuário</h2>

<?= form_open('TipoUsuarioController/atualizar') ?>

    <input type="hidden" name="id" value="<?= $tipo_usuario['id'] ?>">

    <label>Nome:</label>
    <input 
        type="text" 
        name="nome"
        value="<?= $tipo_usuario['nome'] ?>"
    >

    <button type="submit">
        Atualizar
    </button>

<?= form_close() ?>