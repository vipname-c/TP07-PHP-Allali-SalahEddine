<?php foreach ($erreurs as $e): ?><?php /* affiche chaque message d'erreur */ ?>
    <p class="erreur"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form method="post" action="index.php?action=enregistrer"><?php /* POST vers l'action enregistrer */ ?>
    <p>
        <label>Titre *<br>
            <input type="text" name="titre" value="<?= htmlspecialchars($old['titre']) ?>"><?php /* old : valeur déjà saisie */ ?>
        </label>
    </p>
    <p>
        <label>Auteur *<br>
            <input type="text" name="auteur" value="<?= htmlspecialchars($old['auteur']) ?>">
        </label>
    </p>
    <p>
        <label>Année<br>
            <input type="number" name="annee" value="<?= htmlspecialchars($old['annee']) ?>">
        </label>
    </p>
    <button type="submit">Enregistrer</button>
</form>
