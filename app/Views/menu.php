<style>
.main-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
    background-color: #6e2bf1;
}

.navbar {
    flex-grow: 1;
    display: flex;
    justify-content: center;
}

.navbar ul {
    display: flex;
    list-style: none;
    gap: 30px;
    margin: 0;
    padding: 0;
}

.logo img {
    height: 50px;
    border-radius: 100px;
}

.navbar ul li a {
    color: black;
    text-decoration: none;
}

.navbar ul li a:hover {
    color: white;
}
</style>

<header class="main-header">
    <div class="logo">
        <a href="<?= base_url() ?>">
            <img src="<?= base_url('livo.png') ?>" alt="Logo">
        </a>
    </div>

    <nav class="navbar">
        <ul>
            <?php
            $menu = ['Autor','Editora','Genero','Obra','TipoUsuario','Usuario'];

            foreach($menu as $item):
            ?>
                <li>
                    <a href="<?= site_url($item.'Controller/index') ?>">
                        <?= $item ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div style="width:50px;"></div>
</header>