<section style="padding:20px;">
<p>Bienvenue dans l'espace admin.</p>
<h2>Gestion des ressources</h2>

<a href="/admin/ressources/new">+ Ajouter</a>

<table border="1" cellpadding="6">
<tr>
<th>ID</th>
<th>Nom</th>
<th>Type</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php foreach ($ressources as $r): ?>
<tr>
<td><?= esc($r['id']) ?></td>
<td><?= esc($r['name']) ?></td>
<td><?= esc($r['type']) ?></td>
<td><?= esc($r['status']) ?></td>
<td>
<a href="/admin/ressources/edit/<?= $r['id'] ?>">Modifier</a> |
<a href="/admin/ressources/delete/<?= $r['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</section>