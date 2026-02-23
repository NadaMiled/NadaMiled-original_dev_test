<?php $r = $ressource ?? []; ?>

<section class="form-page">
  <h2><?= isset($r['id']) ? 'Modifier' : 'Ajouter' ?> une ressource</h2>

  <form class="resource-form"
        method="post"
        enctype="multipart/form-data"
        action="<?= isset($r['id']) ? '/admin/ressources/update/'.$r['id'] : '/admin/ressources/create' ?>">

    <div class="form-row">
      <label>Nom *</label>
      <input type="text" name="name" required value="<?= esc($r['name'] ?? '') ?>">
    </div>

    <div class="form-grid">
      <div class="form-row">
        <label>Slug *</label>
        <input type="text" name="slug" required placeholder="ex: alloprof" value="<?= esc($r['slug'] ?? '') ?>">
        <small>Identifiant URL (sans espaces, minuscules).</small>
      </div>

      <div class="form-row">
        <label>Type</label>
        <input type="text" name="type" placeholder="ex: siteweb, youtube, livre, application..." value="<?= esc($r['type'] ?? '') ?>">
      </div>
    </div>

    <div class="form-row">
      <label>Description *</label>
      <textarea name="description" required rows="3"><?= esc($r['description'] ?? '') ?></textarea>
    </div>

    <div class="form-row">
      <label>Description longue</label>
      <textarea name="long_description" rows="5"><?= esc($r['long_description'] ?? '') ?></textarea>
    </div>

    <div class="form-grid">
      <div class="form-row">
        <label>Site web *</label>
        <input type="url" name="website" required placeholder="https://..." value="<?= esc($r['website'] ?? '') ?>">
      </div>

      <div class="form-row">
        <label>Gratuit ?</label>
        <select name="is_free">
          <option value="" <?= empty($r['is_free']) ? 'selected' : '' ?>>Choisir...</option>
          <option value="yes" <?= (($r['is_free'] ?? '') === 'yes') ? 'selected' : '' ?>>Oui</option>
          <option value="no" <?= (($r['is_free'] ?? '') === 'no') ? 'selected' : '' ?>>Non</option>
        </select>
      </div>
    </div>

    <div class="form-grid">
      <div class="form-row">
        <label>Note</label>
        <select name="rating">
          <?php $rating = (int)($r['rating'] ?? 5); ?>
          <?php for ($i=1; $i<=5; $i++): ?>
            <option value="<?= $i ?>" <?= $rating === $i ? 'selected' : '' ?>><?= $i ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="form-row">
        <label>Statut</label>
        <select name="status">
          <option value="visible" <?= (($r['status'] ?? 'visible') === 'visible') ? 'selected' : '' ?>>Visible</option>
          <option value="hidden" <?= (($r['status'] ?? '') === 'hidden') ? 'selected' : '' ?>>Masqué</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <label>Image</label>

      <?php if (!empty($r['image_src'])): ?>
        <div class="image-preview">
          <img src="<?= esc($r['image_src']) ?>" alt="preview">
          <div class="image-preview__path"><?= esc($r['image_src']) ?></div>
        </div>
      <?php endif; ?>

      <input type="file" name="image_file" accept="image/*">
      <!--<small>Optionnel. Si tu choisis une image, elle sera copiée dans /public/uploads.</small>-->

       <!-- fallback: champ manuel si aucun upload -->
      <!--<input type="text" name="image_src" placeholder="/assets/images/..." value="<?= esc($r['image_src'] ?? '') ?>">
      <small>Tu peux aussi saisir un chemin d’image existant.</small>
    </div> -->

    <div class="form-actions">
      <button class="btn btn--primary" type="submit">Enregistrer</button>
      <a class="btn btn--ghost" href="/admin">Annuler</a>
    </div>
  </form>
</section>