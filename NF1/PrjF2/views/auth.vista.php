<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Accés i registre
 * Descripció: Dos formularis Tailwind connectats al controlador, amb CSRF i reCAPTCHA.
 */
$titolPagina='Iniciar sessió o registrar-se';
$dissenyOriginal=true;
require BASE_PATH.'/views/parcials/capcalera.php';
?>
    <!-- Contingut principal de la vista 'Login' -->
    <!-- tabindex="-1" permet que l'enllaç de salt traslladi el focus al main. No afegeix el main a l'ordre normal del tabulador --> 
    <!-- max-w-7xl limita l'amplada, mx-auto centra el contingut -->
    <!-- px-4 i py-10 afegeixen espai interior -->
    <main id="main" tabindex="-1" class="max-w-7xl mx-auto px-4 py-10">

        <!-- Títol principal que engloba els dos formularis. -->
        <h1 class="sr-only">Iniciar sessió o registrar-se</h1>

        <!-- Contenidor dels dos formularis -->
        <!-- Fons blanc per destacar sobre el gris clar del body -->
        <!-- Afegim una vora per delimitar visualment la secció sense dependre únicament del color de fons. -->
        <div class="bg-white rounded-lg p-6 md:p-10 border border-slate-400">

            <!-- Grid dels formularis -->
            <!-- En mòbil: una columna (grid-cols-1)-->
            <!-- A partir de md: dues columnes (grid-cols-2) -->
            <!-- gap-10 separa els dos formularis -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                <!-- FORMULARI 1: INICIAR SESSIÓ -->
                <div>
                    <!-- Títol del formulari -->
                    <h2
                        id="titol-login"
                        class="text-2xl font-bold text-[#123D68] text-center mb-8"
                    >
                        INICIAR SESSIÓ
                    </h2>

                    <!-- Formulari d'inici de sessió -->
                    <!-- El controlador rep el POST i valida de nou totes les dades. -->
                    <!-- <form> agrupa els camps d'un formulari -->
                    <!-- space-y-5 separa verticalment els elements fills -->
                    <!-- Associem el formulari al seu títol perquè els lectors de pantalla n'identifiquin la funció. -->
                    <form action="<?= escapar(url('login')) ?>" method="post" class="space-y-5" aria-labelledby="titol-login">
                        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                        <?php if ($accio==='login'): ?>
                            <?php foreach ($errors as $error): ?><p class="text-sm text-red-700" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Camp: correu electrònic -->
                        <div>
                            <!-- <label> identifica què ha d'escriure l'usuari -->
                            <label
                                for="login-email"
                                class="block font-bold text-[#123D68] mb-2"
                            >
                                Correu electrònic *
                            </label>

                            <!-- <input> permet introduir dades -->
                            <!-- És obligatori (required) -->
                            <!-- w-full ocupa tota l'amplada disponible -->
                            <input
                                type="email"
                                id="login-email" value="<?= escapar($accio==='login'?$email:'') ?>"
                                name="email"
                                autocomplete="email"
                                required
                                class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300"
                            >
                        </div>

                        <!-- Camp: contrasenya -->
                        <div>
                            <label
                                for="login-password"
                                class="block font-bold text-[#123D68] mb-2"
                            >
                                Contrasenya *
                            </label>

                            <!-- type="password" oculta els caràcters escrits -->
                            <input
                                type="password"
                                id="login-password"
                                name="password"
                                autocomplete="current-password"
                                required
                                class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300"
                            >
                        </div>

                        <!-- Casella: recordar-me -->
                        <!-- Flex situa la casella i el text en horitzontal -->
                        <div class="flex items-center gap-2">
                            <!-- Casella de 24 x 24 píxels per facilitar la interacció. shrink-0 evita que es redueixi quan falta espai. -->
                            <input
                                type="checkbox"
                                id="recordar"
                                name="remember" value="1" <?= ($accio==='login' && campPost('remember')==='1')?'checked':'' ?>
                                class="w-6 h-6 shrink-0"
                            >

                            <label
                                for="recordar"
                                class="text-sm text-[#123D68]"
                            >
                                Recorda'm durant 30 dies
                            </label>
                        </div>

                        <!-- Només exigim el captcha després de tres intents fallits. -->
                        <?php if ($captchaNecessari): ?>
                            <?php if ($captchaConfig['site_key']!==''): ?>
                                <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                                <div class="g-recaptcha" data-sitekey="<?= escapar($captchaConfig['site_key']) ?>"></div>
                            <?php else: ?><p class="text-red-700">Falta configurar reCAPTCHA al servidor.</p><?php endif; ?>
                        <?php endif; ?>
                        <!-- Botó: iniciar sessió -->
                        <!-- type=submit intenta enviar el formulari -->
                        <button
                            type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-full"
                        >
                            INICIAR SESSIÓ
                        </button>

                        <!-- Enllaç: per recuperar la contrasenya -->
                        <!-- 
                        Pendent de crear la funcionalitat 
                        Informem que la recuperació de contrasenya encara no està disponible.
                        Evitem crear un enllaç que no funciona.
                        -->
                        <p class="text-sm text-center text-slate-700">
                            Recuperació de contrasenya pròximament disponible.
                        </p>
                    </form>
                    <?php if (env('GOOGLE_CLIENT_ID')!=='' && env('GOOGLE_CLIENT_SECRET')!=='' && env('GOOGLE_CALLBACK')!=='' && is_file(BASE_PATH.'/vendor/autoload.php')): ?>
                        <p class="mt-4"><a class="underline text-[#123D68]" href="<?= escapar(url('google')) ?>">Iniciar sessió amb Google</a></p>
                    <?php endif; ?>
                    <?php if (!empty($_SESSION['social_error'])): ?><p class="text-red-700" role="alert"><?= escapar($_SESSION['social_error']) ?></p><?php unset($_SESSION['social_error']); endif; ?>
                </div>

                <!-- FORMULARI 2: REGISTRE -->
                <!-- Línia divisòria vertical en pantalles mitjanes i grans. pl-10 separa el formulari de la línia divisòria. -->
                <div class="md:border-l md:border-slate-300 md:pl-10">
                    <h2
                        id="titol-registre"
                        class="text-2xl font-bold text-[#123D68] text-center mb-8"
                    >
                        REGISTRE
                    </h2>

                    <!-- Formulari de registre -->
                    <!-- Identifiquem semànticament el formulari de registre -->
                    <form id="formulari-registre" action="<?= escapar(url('registre')) ?>" method="post" class="space-y-5" aria-labelledby="titol-registre">
                        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                        <?php if ($accio==='registre'): ?>
                            <?php foreach ($errors as $error): ?><p class="text-sm text-red-700" role="alert"><?= escapar($error) ?></p><?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Camp: nom d'usuari -->
                        <div>
                            <label
                                for="registre-usuari"
                                class="block font-bold text-[#123D68] mb-2"
                            >
                                Nom d'usuari *
                            </label>

                            <input
                                type="text"
                                id="registre-usuari"
                                name="nickname" value="<?= escapar($nickname) ?>"
                                autocomplete="username"
                                required
                                class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300"
                            >
                        </div>

                        <!-- Nom complet: camp obligatori del model d'usuaris. -->
                        <div>
                            <label for="registre-nom" class="block font-bold text-[#123D68] mb-2">Nom complet *</label>
                            <input type="text" id="registre-nom" name="nom" maxlength="100" required value="<?= escapar($nom) ?>" class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300">
                        </div>
                        <!-- Camp: correu electrònic -->
                        <div>
                            <label
                                for="registre-email"
                                class="block font-bold text-[#123D68] mb-2"
                            >
                                Correu electrònic *
                            </label>

                            <!-- És obligatori (required) -->
                            <input
                                type="email"
                                id="registre-email" value="<?= escapar($accio==='registre'?$email:'') ?>"
                                name="email"
                                autocomplete="email"
                                required
                                class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300"
                            >
                        </div>

                        <!-- Camp: contrasenya -->
                        <div>
                            <label
                                for="registre-password"
                                class="block font-bold text-[#123D68] mb-2"
                            >
                                Contrasenya *
                            </label>

                            <input
                                type="password"
                                id="registre-password"
                                name="password"
                                autocomplete="new-password"
                                required
                                class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300"
                            >
                        </div>

                        <!-- Camp: repetir contrasenya -->
                        <div>
                            <label
                                for="registre-confirmar"
                                class="block font-bold text-[#123D68] mb-2"
                            >
                                Repetir contrasenya *
                            </label>

                            <!-- Associem el camp amb el seu missatge d'error accessible -->
                            <input
                                type="password"
                                id="registre-confirmar"
                                name="password2"
                                autocomplete="new-password"
                                aria-describedby="error-contrasenya"
                                required
                                class="w-full bg-slate-100 rounded-lg px-4 py-3 border border-slate-300"
                            >

                            <!-- El lector de pantalla anuncia els errors quan apareixen. -->
                            <p 
                                id="error-contrasenya"
                                role="alert"
                                class="text-sm text-red-700 mt-2">
                            </p>
                        </div>

                        <!-- Casella: acceptació dels termes i condicions -->
                        <div class="flex items-center gap-2">

                            <!-- Casella de 24 x 24 píxels per facilitar la interacció. shrink-0 evita que es redueixi quan falta espai. -->
                            <input
                                type="checkbox"
                                id="termes"
                                name="termes" value="1" <?= ($accio==='registre' && campPost('termes')==='1')?'checked':'' ?>
                                required
                                class="w-6 h-6 shrink-0"
                            >

                            <label
                                for="termes"
                                class="text-sm text-[#123D68]"
                            >
                                Accepto l’ús acadèmic del compte i el tractament de les dades necessàries per accedir al projecte *
                            </label>
                        </div>

                        <!-- Botó: registre -->
                        <button
                            type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-full"
                        >
                            CREAR COMPTE
                        </button>
                        
                        <!-- Missatge accessible sobre el resultat de la validació. -->
                        <p 
                            id="estat-registre"
                            role="status"
                            class="text-sm text-center text-[#123D68]">
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </main>


<script src="<?= escapar(BASE_URL) ?>public/js/registre.js" defer></script>
<?php require BASE_PATH.'/views/parcials/peu.php'; ?>
