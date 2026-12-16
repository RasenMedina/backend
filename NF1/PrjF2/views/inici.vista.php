<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Pàgina d’inici
 * Descripció: Manté el disseny Tailwind original amb fitxes i debats dinàmics.
 */
$titolPagina='Història del futbol, jugadors i entrenadors';
$dissenyOriginal=true;
require BASE_PATH.'/views/parcials/capcalera.php';
?>
    <!-- Contingut principal de la vista 'Home' -->
    <main id="main" tabindex="-1" class="max-w-7xl mx-auto px-4 py-6">
        <!-- Títol principal accessible als lectors de pantalla sense modificar el disseny visual. -->
        <h1 class="sr-only">RAS Football</h1>
        <?php if ($cercaCataleg!==''): ?>
            <p class="mb-4">Resultats per a «<?= escapar($cercaCataleg) ?>». <a class="underline" href="<?= escapar(url()) ?>">Veure tot</a></p>
        <?php endif; ?>
        <?php if ($accio==='cataleg' && $historial): ?>
            <p class="mb-4">Últimes cerques:
            <?php foreach ($historial as $terme): ?><a class="underline" href="<?= escapar(url('cataleg',['search'=>$terme])) ?>"><?= escapar($terme) ?></a> · <?php endforeach; ?></p>
        <?php endif; ?>

        <!--
        En pantalles grans, les dues columnes s'estiren
        fins a tenir la mateixa alçada.
        En mòbil, el contingut continua apilat.
        -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">

            <!-- Columna esquerra: contingut, jugadors i entrenadors -->
            <div class="lg:col-span-2 space-y-6 min-w-0">

                <!-- Secció 1: CONTINGUT DESTACAT -->
                <!-- Afegim una vora per delimitar visualment la secció sense dependre únicament del color de fons. -->
                <section class="bg-white rounded-lg p-6 border border-slate-400" aria-labelledby="titol-destacat" >

                    <h2 id="titol-destacat" class="text-2xl font-bold mb-4">
                        CONTINGUT DESTACAT
                    </h2>

                    <!-- Introducció editorial: contingut real en lloc de text provisional. -->
                    <p class="text-slate-700 leading-relaxed mb-4">
                        Benvingut a <strong>RAS Football</strong>, un espai per descobrir les persones i les idees que han transformat la història del futbol. Aquí trobaràs perfils de llegendes, entrenadors que van revolucionar el joc i debats per comparar èpoques, estils i grans moments.
                    </p>

                    <p class="text-slate-700 leading-relaxed">
                        Comença amb tres futbolistes irrepetibles —Pelé, Maradona i Messi— i tres tècnics que han marcat generacions —Michels, Cruyff i Guardiola—. Explora les seves trajectòries, descobreix què els feia especials i comparteix la teva opinió amb la comunitat.
                    </p>

                    <!-- Subapartat dedicat als futurs rànquings històrics. -->
                    <section 
                        id="ranquings"
                        class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4"
                        aria-labelledby="titol-ranquings"
                    >
                        <!-- Subapartat del contingut destacat: nivell 3. -->
                        <h3 id="titol-ranquings" class="font-bold text-lg text-[#123D68]">
                            Pròximament: rànquings històrics
                        </h3>
                        <p class="text-sm text-slate-700">
                            Comparatives de futbolistes i entrenadors amb criteris transparents i fonts documentades.
                        </p>
                    </section>
                </section>

                <!-- Secció 2: JUGADORS DESTACATS -->
                <!-- id="jugadors" permet arribar-hi des del menú -->
                <!-- Afegim una vora per delimitar visualment la secció sense dependre únicament del color de fons. -->
                <section id="jugadors" class="bg-white rounded-lg p-6 border border-slate-400" aria-labelledby="titol-jugadors">

                    <h2 id="titol-jugadors" class="text-2xl font-bold mb-4">
                        JUGADORS DESTACATS
                    </h2>

                    <!-- Una columna al mòbil, dues en tauleta i tres en pantalles amples. -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                        <!-- El model recupera les fitxes: només les recorrem i mostrem. -->
                        <?php foreach ($fitxesJugadors as $fitxa): ?>
                            <?php require BASE_PATH.'/views/parcials/fitxa.vista.php'; ?>
                        <?php endforeach; ?>
                        <?php if (!$fitxesJugadors): ?><p>Cap resultat.</p><?php endif; ?>
                    </div>
                </section>

                <!-- Secció 3: ENTRENADORS DESTACATS -->
                <!-- id="entrenadors" permet arribar-hi des del menú -->
                 <!-- Afegim una vora per delimitar visualment la secció sense dependre únicament del color de fons. -->
                <section id="entrenadors" class="bg-white rounded-lg p-6 border border-slate-400" aria-labelledby="titol-entrenadors">

                    <h2 id="titol-entrenadors" class="text-2xl font-bold mb-4">
                        ENTRENADORS DESTACATS
                    </h2>

                    <!-- Una columna al mòbil, dues en tauleta i tres en pantalles amples. -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                        <!-- El model recupera les fitxes: només les recorrem i mostrem. -->
                        <?php foreach ($fitxesEntrenadors as $fitxa): ?>
                            <?php require BASE_PATH.'/views/parcials/fitxa.vista.php'; ?>
                        <?php endforeach; ?>
                        <?php if (!$fitxesEntrenadors): ?><p>Cap resultat.</p><?php endif; ?>
                    </div>
                </section>
            </div>

            <!-- Columna dreta: FÒRUM -->
            <!-- id="forum" permet arribar-hi des del menú -->
            <!-- Fòrum: la columna creix amb el contingut principal; debats de mostra, sense enllaços ficticis. -->
            <!-- Afegim una vora per delimitar visualment la secció sense dependre únicament del color de fons. -->
            <aside id="forum" class="forum-column bg-white rounded-lg p-6 flex flex-col border border-slate-400" aria-labelledby="titol-forum">

                <h2 id="titol-forum" class="text-2xl font-bold text-center mb-6">
                    FÒRUM
                </h2>

                <p class="text-sm text-slate-700 mb-5">
                    Conversa sobre la història del futbol. <a class="underline" href="<?= escapar(url('llistar')) ?>">Veure tots els debats<?= usuariId()!==null?' i gestionar els meus':'' ?></a>.
                </p>

                <!--
                    Contenidor dels cinc debats:
                    flex: 1 permet aprofitar l'alçada disponible.
                    flex-col: col·loca les targetes verticalment.
                    gap-4: manté una separació uniforme de 16 píxels.
                -->
                <div class="flex flex-col flex-1 gap-4">

                    <!-- Les targetes de debat ara provenen de la taula articles. -->
                    <?php foreach ($debats as $debat): ?>
                        <article class="bg-slate-200 border border-slate-300 rounded-xl p-5 flex-1 flex flex-col justify-center gap-2">
                            <h3 class="font-bold text-[#123D68] mb-2"><?= escapar($debat['titol']) ?></h3>
                            <p class="text-sm text-slate-800"><?= escapar(mb_strimwidth($debat['cos'],0,180,'…')) ?></p>
                        </article>
                    <?php endforeach; ?>
                    <?php if (!$debats): ?><p>Encara no hi ha debats.</p><?php endif; ?>
                </div>
            </aside>
        </div>
    </main>


<?php require BASE_PATH.'/views/parcials/peu.php'; ?>
