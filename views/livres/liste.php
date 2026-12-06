<?php if (empty($livres)): ?><?php /* syntaxe alternative : if ... endif */ ?>
    <p>Aucun livre pour le moment.</p>
<?php else: ?>
    <table>
        <tr><th>Titre</th><th>Auteur</th><th>Année</th><th></th></tr>
        <?php foreach ($livres as $livre): ?><?php /* une ligne par livre */ ?>
        <tr>
            <td><?= htmlspecialchars($livre['titre']) ?></td>
            <td><?= htmlspecialchars($livre['auteur']) ?></td>
            <td><?= htmlspecialchars($livre['annee'] ?? '–') ?></td><?php /* '–' si l'année est NULL */ ?>
            <td>
                <form method="post" action="index.php?action=supprimer"
                      onsubmit="return confirm('Supprimer ce livre ?');"><?php /* POST + confirmation JS */ ?>
                    <input type="hidden" name="id" value="<?= (int) $livre['id'] ?>"><?php /* (int) : sécurité */ ?>
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
