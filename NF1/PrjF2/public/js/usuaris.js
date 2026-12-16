/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Gestió AJAX d'usuaris
 * Descripció: Consulta i modifica comptes sense recarregar la pàgina.
 */
const llista = document.querySelector('#llista-usuaris');
const estat = document.querySelector('#estat-usuaris');
const base = llista.dataset.endpoint;

async function peticio(accio, opcions) {
    const resposta = await fetch(base + '&accio=' + encodeURIComponent(accio), opcions);
    const dades = await resposta.json();
    if (!resposta.ok) throw new Error(dades.error || 'Error de servidor');
    return dades;
}
function botoAccio(cell, text, accio, usuari, valor) {
    const boto = document.createElement('button');
    boto.textContent = text;
    boto.addEventListener('click', async () => {
        if (!confirm(text + ': ' + usuari.nickname + '?')) return;
        boto.disabled = true;
        try {
            await peticio(accio, {
                method:'POST',
                body:new URLSearchParams({id:usuari.id,valor,csrf_token:document.querySelector('#csrf-admin').value})
            });
            await carregarUsuaris();
        } catch(e) { estat.textContent=e.message; boto.disabled=false; }
    });
    cell.append(boto);
}
async function carregarUsuaris() {
    try {
        const dades = await peticio('llistar-usuaris');
        llista.replaceChildren();
        for (const u of dades.users) {
            const fila=llista.insertRow();
            const admin=Number(u.admin)===1, bloquejat=Number(u.blocked)===1;
            // textContent evita interpretar un nickname com a HTML.
            for (const valor of [u.nickname,u.email,admin?'Admin':'Usuari',bloquejat?'Bloquejat':'Actiu']) {
                fila.insertCell().textContent=valor;
            }
            const cell=fila.insertCell();
            if (Number(u.id)!==Number(dades.actual)) {
                if (!bloquejat) botoAccio(cell,admin?'Treure rol admin':'Fer admin','canviar-rol',u,admin?'0':'1');
                if (!admin) {
                    botoAccio(cell,bloquejat?'Desbloquejar':'Bloquejar','bloquejar-usuari',u,bloquejat?'0':'1');
                    botoAccio(cell,'Eliminar','eliminar-usuari',u,'');
                }
            }
        }
        estat.textContent='Usuaris carregats: '+dades.users.length;
    } catch(e) { estat.textContent=e.message; }
}
carregarUsuaris();
