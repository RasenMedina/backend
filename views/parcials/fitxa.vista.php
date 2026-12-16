<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Targeta de futbol
 * Descripció: Mostra una fitxa editorial amb la mateixa estructura accessible del disseny.
 */
// El JSON desat a la BD conté parelles [etiqueta, valor].
$dadesFitxa=json_decode($fitxa['dades'],true) ?: [];
?>
<article class="bg-slate-100 border border-slate-200 rounded-xl p-4 min-w-0 flex flex-col gap-3">
    <img class="portrait" src="<?= escapar(BASE_URL.'public/assets/images/'.$fitxa['imatge']) ?>" alt="<?= escapar($fitxa['alt_text']) ?>" loading="lazy" decoding="async" width="320" height="240">
    <h3 class="text-xl font-bold text-[#123D68]"><?= escapar($fitxa['titol']) ?></h3>
    <dl class="fact-list text-sm text-slate-800">
        <?php foreach ($dadesFitxa as $parella): ?>
            <div><dt><?= escapar((string)$parella[0]) ?></dt><dd><?= escapar((string)$parella[1]) ?></dd></div>
        <?php endforeach; ?>
    </dl>
    <p class="text-sm text-slate-800 leading-relaxed"><?= escapar($fitxa['descripcio']) ?></p>
    <?php if (preg_match('~^https://~i',$fitxa['font_url'])): ?>
        <p class="text-xs text-slate-600 mt-auto"><a class="underline" href="<?= escapar($fitxa['font_url']) ?>" target="_blank" rel="noopener noreferrer"><?= escapar($fitxa['font_text']) ?></a>.</p>
    <?php endif; ?>
</article>
