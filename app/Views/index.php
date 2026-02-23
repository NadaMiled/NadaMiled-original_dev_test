

<!-- CONTENT -->

<?php
$filters = $filters ?? [];
$q = esc($filters['q'] ?? '');
$type = esc($filters['type'] ?? '');
$is_free = esc($filters['is_free'] ?? '');
$min_rating = esc($filters['min_rating'] ?? '');
?>

<section class="filters">
  <form class="filters__form" method="get" action="/">
    <input class="filters__input" type="text" name="q" placeholder="Rechercher..." value="<?= $q ?>">

    <input class="filters__input" type="text" name="type" placeholder="Type (ex: siteweb)" value="<?= $type ?>">

    <select class="filters__select" name="is_free">
      <option value="" <?= $is_free === '' ? 'selected' : '' ?>>Gratuit ?</option>
      <option value="yes" <?= $is_free === 'yes' ? 'selected' : '' ?>>Oui</option>
      <option value="no" <?= $is_free === 'no' ? 'selected' : '' ?>>Non</option>
    </select>

    <select class="filters__select" name="min_rating">
      <option value="" <?= $min_rating === '' ? 'selected' : '' ?>>Note</option>
      <?php for ($i=1; $i<=5; $i++): ?>
        <option value="<?= $i ?>" <?= ((string)$i === $min_rating) ? 'selected' : '' ?>><?= $i ?>+</option>
      <?php endfor; ?>
    </select>

    
    <a class="btn btn--ghost" href="/">Réinitialiser</a>
	<button class="btn btn--primary" type="submit">Filtrer</button>
  </form>
</section>


	<table class="repertoire">
		<?php foreach($ressources as $ressource) { ?>
			<tr>
				<td class="ressource_image"><img src="<?= esc($ressource['image_src']) ?>" alt="<?= esc($ressource['name']) ?>"/></td>
				<td>
					<strong><?= esc($ressource['name']) ?></strong><br/>
					<?= esc($ressource['description']) ?><br/>
					<a href="<?= esc($ressource['website'], 'url') ?>" target="_blank">Visitez le site web</a> 
					<a href="/ressource/<?= esc($ressource['slug'], 'url') ?>">Plus d'info</a>
				</td>
			</tr>
		<?php } ?>	
	</table>

</section>



