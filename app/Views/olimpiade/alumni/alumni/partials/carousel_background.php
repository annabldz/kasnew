<?php
$backgroundImage = '';
if (!empty($background) && isset($background->background_file)) {
    $backgroundImage = base_url('assets/img/' . $background->background_file);
} else {
    $backgroundImage = base_url('assets/img/default_background.jpg'); // Fallback image
}
?>
<div class="container">
    <h2>Edit Background</h2>
    <form action="<?= base_url('filter/save_background') ?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="background_file">Pilih Gambar Background:</label>
            <input type="file" name="background_file" id="background_file" class="form-control">
            <?php if ($backgroundImage): ?>
                <img src="<?= $backgroundImage ?>" alt="Current Background" style="max-width: 100%; margin-top: 10px;">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
