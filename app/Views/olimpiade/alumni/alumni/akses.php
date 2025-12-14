<h3>Kelola Akses Menu untuk Level: <?= esc($group->nama_level) ?></h3>

<form action="<?= site_url('alumni/menu/save') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="id_level" value="<?= esc($group->id_level) ?>">

    <?php foreach ($menus as $menu): ?>
        <div style="margin-left: <?= $menu->parent_id == 0 ? '0px' : '30px' ?>;">
            <label> 
                <input type="checkbox" 
                       name="menus[]" 
                       value="<?= esc($menu->id_menu) ?>" 
                       <?= $menu->has_access ? 'checked' : '' ?>>
                <?= esc($menu->title) ?>
            </label>
        </div>
    <?php endforeach; ?>

    <br>
    <button type="submit">Simpan Akses</button>
</form>
