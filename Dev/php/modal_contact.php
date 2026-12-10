<?php
$sujet = rawurlencode('Question au sujet de votre covoiturage');
$message = rawurlencode(
    'Bonjour ' . $contact['prenom'] . ",\r\n\r\n"
    . 'Je vous contacte au sujet du trajet du ' . date_fr($contact['date'])
    . ', de ' . $contact['depart_libelle'] . ' à ' . $contact['arrivee_libelle']
    . ".\r\n\r\nCordialement,"
);
?>
<div class="modal fade" id="<?= e($contactModalId) ?>" tabindex="-1"
    aria-labelledby="<?= e($contactModalId) ?>-titre" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="<?= e($contactModalId) ?>-titre">Contacter <?= e($contact['prenom']) ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($contact['afficher_telephone']) && !empty($contact['telephone'])): ?>
                    <p>Numéro de téléphone : <strong><?= e($contact['telephone']) ?></strong></p>
                    <button type="button" class="btn-ud btn-ud-bleu" data-copy="<?= e($contact['telephone']) ?>">
                        Copier le numéro
                    </button>
                <?php endif; ?>

                <?php if (!empty($contact['afficher_email']) && !empty($contact['email'])): ?>
                    <p>Adresse e-mail : <strong><?= e($contact['email']) ?></strong></p>
                    <button type="button" class="btn-ud btn-ud-bleu" data-copy="<?= e($contact['email']) ?>">
                        Copier l'adresse
                    </button>
                    <a class="btn-ud btn-ud-bleu"
                        href="mailto:<?= e($contact['email']) ?>?subject=<?= $sujet ?>&body=<?= $message ?>">
                        Envoyer un mail
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
