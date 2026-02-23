

<!-- CONTENT -->


<section class="auth">
  <div class="auth-card">
    <h2>Connexion</h2>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-error">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form class="auth-form" action="/account/login" method="post">
      <div class="form-row">
        <label for="username">Nom d'utilisateur</label>
        <input id="username" type="text" name="username" autocomplete="username" required>
      </div>

      <div class="form-row">
        <label for="password">Mot de passe</label>
        <input id="password" type="password" name="password" autocomplete="current-password" required>
      </div>

      <div class="auth-actions">
        <button class="btn btn--primary" type="submit">Connexion</button>
        <a class="btn btn--ghost" href="/">Annuler</a>
      </div>
    </form>
  </div>
</section>