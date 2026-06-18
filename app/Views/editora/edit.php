<h2>Editora #<?=$editora['id']?></h2>
<hr>
<?=form_open('EditoraController/salvar')?>
    <label>Nome: </label>
    <input name='nome' type="text" value='<?=$editora['nome']?>'>
    <input name='email' type="email" value='<?=$editora['email']?>'>
    <input name='telefone' type="number" value='<?=$editora['telefone']?>'>
    <input name='id' type="hidden" value='<?=$editora['id']?>'>
    <button type='submit'>Atualizar</button>
    <?=anchor(
        'EditoraController/index',
        'Voltar'
    )?>
<?=form_close()?>