<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Peu compartit
 * Descripció: Mapa del lloc, informació del projecte i fonts.
 */
?>
  <footer id="sobre-nosaltres" class="bg-[#123D68] text-white mt-8 border-t-2 border-slate-400">

    <!-- Contenidor centrat i adaptable: les tres columnes s'apilen al mòbil. -->
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!--
            Footer de tres columnes de la mateixa amplada.
            En mòbil es mostra una única columna.
            En pantalles mitjanes i grans, tres columnes uniformes.
        -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">

            <!-- Identitat, autoria i drets d'autor agrupats al mateix bloc. -->
            <div>
                <!-- Destaquem semànticament el nom del projecte. -->
                <p>
                    <strong>RAS Football</strong>
                </p>
                <p class="mt-1">
                    Projecte personal de Rasen Mediñà i Masdeu
                </p>
                <p class="mt-3 text-slate-200">
                    &copy; 2026 RAS Football. Projecte acadèmic.
                </p>
            </div>

            <!-- El mapa de navegació complementa el menú principal. -->
            <nav aria-label="Mapa del lloc">
                <h2 class="font-bold text-base mb-3">Mapa del lloc</h2>
                <ul class="space-y-2">
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url('inici')) ?>">Inici</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url()) ?>#jugadors">Jugadors destacats</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url()) ?>#entrenadors">Entrenadors destacats</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url()) ?>#ranquings">Rànquings</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url('llistar')) ?>">Fòrum</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url()) ?>#sobre-nosaltres">Sobre nosaltres</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url('contacte')) ?>">Contacte</a></li>
                    <li><a class="underline-offset-4 hover:underline" href="<?= escapar(url('login')) ?>">Iniciar sessió / registre</a></li>
                </ul>
            </nav>

            <!-- Secció de recursos i fonts de consulta del projecte. -->
            <section aria-labelledby="titol-fonts">
                <h2 id="titol-fonts" class="font-bold text-base mb-3">Fonts i futbol</h2>
                <ul class="space-y-2">
                    <li><a class="hover:underline" href="https://www.fifa.com/" target="_blank" rel="noopener noreferrer">FIFA (obre una pestanya nova)</a></li>
                    <li><a class="hover:underline" href="https://www.uefa.com/" target="_blank" rel="noopener noreferrer">UEFA (obre una pestanya nova)</a></li>
                    <li><a class="hover:underline" href="https://commons.wikimedia.org/" target="_blank" rel="noopener noreferrer">Wikimedia Commons (obre una pestanya nova)</a></li>
                </ul>
                <p class="mt-4 text-xs text-slate-200">Les fotografies s'atribueixen a cada fitxa. Les estadístiques no verificades s'indiquen explícitament.</p>
            </section>
        </div>
    </div>
  </footer>
</body>
</html>