<?php
/**
 * Popup de imagen en la home (sitio.php > 'popup'). Se muestra una vez por pestaña:
 * al cerrarlo no vuelve a aparecer hasta cerrar la pestaña (sessionStorage, ver main.js > promoModal).
 *   'imagen' => ruta en assets/img/ (o ['es'=>..,'en'=>..,'pt'=>..] para una imagen por idioma)
 *   'id'     => identificador; cambiarlo cuando se cambia el popup, así se vuelve a mostrar a todos
 *   'url'    => opcional: link al tocar la imagen ('reservar' = botón Reservar del sitio)
 *   'whatsapp' => opcional: en vez de url, abre WhatsApp con este mensaje (traducible)
 *   'alt'    => texto alternativo (traducible)
 * No se muestra si una promoción ya tiene su propio popup (data/promociones.php > 'popup').
 */
$pop = sitio('popup');
if (!$pop || !empty($promo_popup)) return;
$pop_img = tr($pop['imagen']);
$pop_url = empty($pop['url']) ? '' : ($pop['url'] === 'reservar' ? reservar_url() : $pop['url']);
if (!empty($pop['whatsapp'])) $pop_url = wa_link(tr($pop['whatsapp']));
$pop_alt = empty($pop['alt']) ? '' : tr($pop['alt']);
?>
<div class="modal fade promo-modal promo-modal--imagen" id="promoModal" tabindex="-1" aria-label="<?= e($pop_alt) ?>" aria-hidden="true" data-promo="<?= e($pop['id']) ?>">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <button type="button" class="promo-modal-close" data-bs-dismiss="modal" aria-label="<?= e(t('nav_cerrar')) ?>"><i class="ph-light ph-x" aria-hidden="true"></i></button>
      <?php if ($pop_url): ?><a href="<?= e($pop_url) ?>"<?= es_externa($pop_url) ? ' target="_blank" rel="noopener"' : ' data-bs-dismiss="modal"' ?>><?php endif; ?>
        <img src="<?= e(img($pop_img)) ?>" <?= img_dims($pop_img) ?> alt="<?= e($pop_alt) ?>" loading="lazy">
      <?php if ($pop_url): ?></a><?php endif; ?>
    </div>
  </div>
</div>
