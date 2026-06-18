<div class="container mt-5">

    <h2 class="mb-4">
        Editar Autor #<?= $autor['id'] ?>
    </h2>

    <hr>

    <?= form_open('AutorController/salvar') ?>

        <input 
            type="hidden" 
            name="id"
            value="<?= $autor['id'] ?>"
        >

        <div class="mb-3">
            <label class="form-label">
                Nome:
            </label>

            <input 
                type="text"
                name="nome"
                class="form-control"
                value="<?= $autor['nome'] ?>"
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Atualizar
        </button>

        <a 
            href="<?= site_url('AutorController/index') ?>"
            class="btn btn-secondary"
        >
            Voltar
        </a>

    <?= form_close() ?>

</div>