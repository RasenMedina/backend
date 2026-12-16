<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Capçalera compartida
 * Descripció: Logotip, cercador i navegació Tailwind segons la sessió.
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <!-- Codificació de caràcters que permet accents i caràcters especials -->
    <meta charset="UTF-8">
    
    <!-- Perquè la pàgina s'adapti a l'amplada del dispositiu corresponent (responsivitat) -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Títol de la pàgina: important per SEO -->
    <title><?= escapar($titolPagina) ?> | RAS Football</title>

    <!-- Favicon de RAS Football: icona que apareix a la pestanya del navegador -->
    <link
        rel="icon"
        type="image/svg+xml"
        href="<?= escapar(BASE_URL) ?>public/assets/images/logo.svg"
    >
    
    <!-- Descripció de la web pels cercadors -->
    <meta 
      name="description"
      content="Descobreix la història del futbol, jugadors i entrenadors destacats, rànquings i debats de la comunitat a RAS Football."
    >

    <!-- Autor del projecte -->
    <meta name="author" content="Rasen Mediñà i Masdeu">

    <!-- Idioma i indexació: l'idioma principal ja s'indica a html lang="ca" -->
    <meta name="robots" content="index, follow">

    <!-- Full d'estils generat per Tailwind CSS -->
    <link rel="stylesheet" href="<?= escapar(BASE_URL) ?>public/css/tailwind.css">

    <!-- Millores d’accessibilitat: drecera de teclat i focus visible -->
    <link rel="stylesheet" href="<?= escapar(BASE_URL) ?>public/css/accessibilitat.css">
    <?php if (!($dissenyOriginal ?? false)): ?><link rel="stylesheet" href="<?= escapar(BASE_URL) ?>public/css/estils.css"><?php endif; ?>
</head>

<!-- El body amb un color de fons gris molt clar -->
<body class="bg-slate-100">

    <!-- Primera opció de teclat: salta directament al contingut main -->
    <a class="skip-link" href="#main">
        Salta al contingut principal
    </a>


    <!-- Capçalera principal amb un fons blau fosc personalitzat [#123D68], text en blanc i padding 6 (24px) -->
    <header class="bg-[#123D68]  text-white p-6 border-b-2 border-slate-400">
    
        <!-- Contenidor que organitza els elements en horitzontal: centrem verticalment, repartim espai entre elements, separació de 6 entre elements -->
        <!-- En mòbil els elements poden ocupar diverses files (flex-wrap permet que els elements passin a una altra fila quan no hi caben) -->
        <!-- En pantalles mitjanes o grans mantenim una sola fila -->
        <div class="flex flex-wrap md:flex-nowrap items-center justify-between gap-6">
        
            <!-- Logotip de RAS Football que enllaça amb la vista 'Home': afegim espai interior horitzontal i vertical, arrodonim cantonades -->
            <!-- el text alternatiu de la imatge proporciona també el nom accessible de l'enllaç, sense necessitat d'afegir un aria-label redundant --> 
            <!-- Posem un fons clar perquè destaqui el logotip, cantonades arrodonides (xl), 16px de pàdding horitzontal (px-4), 8 píxels de padding vertical (py-2) -->
            <a 
                href="<?= escapar(url('inici')) ?>" 
                class="bg-slate-100 rounded-xl px-4 py-2 border border-slate-400"
            >
                
                <!-- Imatge del logotip: establim un amplada de 128 píxels (w-32) i calculem automàticament l'alçada (h-auto) -->
                <img
                src="<?= escapar(BASE_URL) ?>public/assets/images/logo.svg"
                alt="RAS Football - Pàgina d'inici"
                class="w-32 h-auto logo-ras"
                >
            </a>

            <!-- Cercador amb etiqueta visual: ocupa l'amplada disponible, fins a un límit -->
            <!-- Posem un fons clar, text blau fosc,  padding horitzontal (px-6), padding vertical (py-3), màxima amplitud, cantonades arrodonides -->
            <!-- Regió semàntica destinada a la cerca de contingut. -->
            <form method="get" action="<?= escapar(BASE_URL) ?>index.php" role="search" class="w-full max-w-md">
                <input type="hidden" name="accio" value="cataleg">
                <!-- Opció de teclat (accessibilitat) -->
                <label for="cerca-principal" class="block text-sm font-bold mb-2">
                    Buscar jugador o entrenador
                </label>

                <input
                    id="cerca-principal" name="search" value="<?= escapar($cercaCataleg ?? '') ?>"
                    type="search" maxlength="150"
                    placeholder="Escriu un nom..."
                    class="bg-slate-100 text-[#123D68] placeholder:text-slate-600 border-2 border-slate-500 px-6 py-3 w-full rounded-full"
                >
                <button type="submit" class="visually-hidden">Cercar</button>
            </form>

            <!-- Botó que enllaçarà amb la vista de login: el botó s'enfosqueix quan hi passem el ratolí -->
            <!-- Posem un fons clar, text blau fosc, en negreta, padding horitzontal (px-6), padding vertical (py-3), cantonades arrodonides -->
            <?php if (($accio??'')==='login' || ($accio??'')==='registre'): ?>
            <a href="<?= escapar(url()) ?>" class="bg-slate-100 hover:bg-slate-200 text-[#123D68] font-bold px-6 py-3 rounded-full">TORNAR A L'INICI</a>
            <?php elseif (usuariId()===null): ?>
            <a href="<?= escapar(url('login')) ?>" class="bg-slate-100 hover:bg-slate-200 text-[#123D68] font-bold px-6 py-3 rounded-full">INICIAR SESSIÓ</a>
            <?php else: ?>
            <a href="<?= escapar(url('perfil')) ?>" class="bg-slate-100 hover:bg-slate-200 text-[#123D68] font-bold px-6 py-3 rounded-full"><?= escapar($_SESSION['nickname']) ?></a>
            <?php endif; ?>
        </div>
  </header>

    <!-- Menú de navegació principal -->
    <!-- Afegim 12 píxels de marge superior (mt-3) -->
    <?php if (!in_array($accio??'',['login','registre'],true)): ?>
    <nav 
        aria-label="Navegació principal"
        class="bg-[#123D68] text-white mt-3 border-y border-slate-400"> 

        <!--
        flex: distribueix els enllaços en una fila
        flex-wrap: permet passar a una altra línia si falta espai
        justify-center: centra els elements horitzontalment
        gap-6: separació entre enllaços
        p-4: espai interior de 16 píxels
        -->
        <div 
            class="flex
            flex-wrap
            justify-center
            gap-6
            p-4
            font-bold
            text-sm"
        >
            
            <!-- Enllaç a la pàgina actual -->
            <a href="<?= escapar(url('inici')) ?>"
                <?= ($accio??'')==='inici'?'aria-current="page"':'' ?>
                class="hover:underline">
                INICI
            </a>

            <!-- Enllaços a les seccions de la mateixa Home -->
            
            <a href="<?= escapar(url()) ?>#jugadors" class="hover:underline">
                JUGADORS
            </a>

            
            <a href="<?= escapar(url()) ?>#entrenadors" class="hover:underline">
                ENTRENADORS
            </a>

            
            <!-- Enllaç intern a l'avís dels futurs rànquings. -->
            <a href="<?= escapar(url()) ?>#ranquings" class="hover:underline">
                RÀNKINGS
            </a>

            
            <!-- Enllaç intern a la secció del fòrum. -->
            <a href="<?= escapar(url('llistar')) ?>" class="hover:underline">
                FÒRUM
            </a>

             
            <!-- Enllaç intern a la informació del projecte. -->
            <a href="<?= escapar(url()) ?>#sobre-nosaltres" class="hover:underline">
                SOBRE NOSALTRES
            </a>

            
            
            <a class="hover:underline" href="<?= escapar(url('contacte')) ?>">CONTACTE</a>
            <?php if (usuariId()!==null): ?>
                <a class="hover:underline" href="<?= escapar(url('jugadors')) ?>">GESTIÓ JUGADORS</a>
                <a class="hover:underline" href="<?= escapar(url('perfil')) ?>">PERFIL</a>
                <?php if (esAdmin()): ?><a class="hover:underline" href="<?= escapar(url('usuaris')) ?>">ADMIN</a><?php endif; ?>
                <form method="post" action="<?= escapar(url('logout')) ?>">
                    <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                    <button class="hover:underline" type="submit">SORTIR</button>
                </form>
            <?php endif; ?>
        </div>
  </nav>
  <?php endif; ?>

