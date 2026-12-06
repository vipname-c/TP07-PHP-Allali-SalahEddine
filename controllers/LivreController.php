<?php
// controllers/LivreController.php : le Contrôleur. Ni SQL, ni gros blocs HTML.
require_once __DIR__ . '/../models/Livre.php'; // il a besoin du Modèle

class LivreController
{
    private Livre $modele; // le Modèle utilisé par les actions

    public function __construct()
    {
        $this->modele = new Livre(); // on crée le Modèle une fois
    }

    /** GET index.php?action=liste */
    public function liste(): void
    {
        $livres = $this->modele->getAll();   // 1. demander les données au Modèle
        $this->render('livres/liste', [      // 2. choisir la Vue et lui passer les variables
            'titrePage' => 'Catalogue',
            'livres'    => $livres,
        ]);
    }

    /** GET index.php?action=formulaire */
    public function formulaire(): void
    {
        $this->render('livres/formulaire', [
            'titrePage' => 'Ajouter un livre',
            'erreurs'   => [],                                        // aucune erreur au départ
            'old'       => ['titre' => '', 'auteur' => '', 'annee' => ''], // champs vides
        ]);
    }

    /** POST index.php?action=enregistrer */
    public function enregistrer(): void
    {
        $titre  = trim($_POST['titre']  ?? ''); // trim enlève les espaces ; ?? '' évite l'erreur si absent
        $auteur = trim($_POST['auteur'] ?? '');
        $annee  = trim($_POST['annee']  ?? '');

        $erreurs = []; // liste des messages d'erreur
        if ($titre === '') {
            $erreurs[] = 'Le titre est obligatoire.';
        }
        if ($auteur === '') {
            $erreurs[] = "L'auteur est obligatoire.";
        }
        if ($annee !== '' && !ctype_digit($annee)) { // année facultative mais, si saisie, uniquement des chiffres
            $erreurs[] = "L'année doit être un nombre.";
        }

        if ($erreurs) { // tableau non vide => il y a des erreurs
            $this->render('livres/formulaire', [
                'titrePage' => 'Ajouter un livre',
                'erreurs'   => $erreurs,
                'old'       => compact('titre', 'auteur', 'annee'), // compact : ['titre'=>$titre, ...] pour ne pas tout retaper
            ]);
            return; // on s'arrête : pas d'insertion
        }

        // annee vide => null, sinon conversion en entier
        $this->modele->create($titre, $auteur, $annee === '' ? null : (int) $annee);
        $this->redirect('liste'); // Post/Redirect/Get : évite le double envoi avec F5
    }

    /** POST index.php?action=supprimer */
    public function supprimer(): void
    {
        $id = (int) ($_POST['id'] ?? 0); // id converti en entier (0 si absent)
        if ($id > 0) {                   // id valide
            $this->modele->delete($id);  // le Modèle supprime
        }
        $this->redirect('liste'); // retour à la liste
    }

    // ---------- Outils internes ----------

    /** Charge une vue en lui transmettant des variables */
    private function render(string $vue, array $donnees = []): void
    {
        extract($donnees); // chaque clé devient une variable : 'livres' => $livres
        require __DIR__ . '/../views/layout/header.php';          // début de page
        require __DIR__ . '/../views/' . $vue . '.php';           // contenu de la vue choisie
        require __DIR__ . '/../views/layout/footer.php';          // fin de page
    }

    private function redirect(string $action): void
    {
        header('Location: index.php?action=' . $action); // demande au navigateur d'aller sur une page GET
        exit; // stoppe le script : rien d'autre ne doit être envoyé
    }
}
