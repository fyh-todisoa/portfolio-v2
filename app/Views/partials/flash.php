<?php
// Affichage des messages flash (CV non disponible, etc.)
$cvUnavailable = isset($_GET['cv_unavailable']) && $_GET['cv_unavailable'] === '1';
?>

<?php if ($cvUnavailable): ?>
<div class="flash-message flash-message--info" role="alert" id="flashMessage"
     style="margin:0;border-radius:0;padding:1rem 2rem;display:flex;align-items:center;gap:1rem;background:#ECF2F1;border-bottom:1px solid #C4D4D1;">
    <i class="fas fa-info-circle" aria-hidden="true" style="color:var(--color-terracotta);flex-shrink:0;"></i>
    <span style="font-size:.875rem;color:var(--color-dark-soft);">
        Le CV n'est pas encore disponible au téléchargement. Vous pouvez me contacter directement pour en obtenir une copie.
    </span>
    <button type="button" onclick="this.parentElement.remove()" aria-label="Fermer"
            style="margin-left:auto;background:none;border:none;cursor:pointer;color:var(--color-gray);font-size:1rem;">
        <i class="fas fa-times" aria-hidden="true"></i>
    </button>
</div>
<?php endif; ?>
