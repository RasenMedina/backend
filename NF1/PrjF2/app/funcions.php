<?php
// Autor: Rasen Medina | Funcions comunes.
// Escapem en mostrar les dades, no abans de guardar-les a MySQL.
function escapar(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
