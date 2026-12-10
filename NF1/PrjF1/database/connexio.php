<?php
// Autor: Rasen Medina | Connexió PDO de la PrjF1.
function connectarBD(): PDO
{
    // Credencials locals de XAMPP; no són adequades per a producció.
    return new PDO('mysql:host=127.0.0.1;dbname=pt04_rasen_medina;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Llança excepcions.
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Files associatives.
        PDO::ATTR_EMULATE_PREPARES => false // Consultes preparades natives.
    ]);
}
