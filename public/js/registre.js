/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Validació del registre al navegador
 * Descripció: Ajuda a detectar discrepàncies entre contrasenyes abans del POST.
 */
const formulari=document.getElementById('formulari-registre');
const contrasenya=document.getElementById('registre-password');
const confirmacio=document.getElementById('registre-confirmar');
const error=document.getElementById('error-contrasenya');
if (formulari) {
    formulari.addEventListener('submit', event => {
        if (contrasenya.value !== confirmacio.value) {
            // Evitem el POST només si hi ha un error; PHP valida igualment al servidor.
            event.preventDefault();
            error.textContent='Les contrasenyes no coincideixen.';
            confirmacio.setAttribute('aria-invalid','true');
            confirmacio.focus();
        }
    });
    function netejarMissatges() {
        error.textContent='';
        confirmacio.removeAttribute('aria-invalid');
    }
    contrasenya.addEventListener('input',netejarMissatges);
    confirmacio.addEventListener('input',netejarMissatges);
}
