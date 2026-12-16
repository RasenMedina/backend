// AJAX amb fetch natiu: no cal instal·lar jQuery.
const llista = document.querySelector('#llista-usuaris');
const estat = document.querySelector('#estat-usuaris');
async function peticio(url, opcions) {
    const resposta = await fetch(url, opcions);
    const dades = await resposta.json();
    if (!resposta.ok) throw new Error(dades.error || 'Error de servidor');
    return dades;
}
async function carregarUsuaris() {
    try {
        const dades = await peticio('index.php?accio=llistar-usuaris');
        llista.replaceChildren();
        for (const u of dades.users) {
            const fila = llista.insertRow();
            // textContent mostra text literal: evita XSS amb noms introduïts per usuaris.
            for (const valor of [u.nickname,u.email,Number(u.admin)===1?'Admin':'Usuari']) fila.insertCell().textContent=valor;
            const cell=fila.insertCell();
            if (Number(u.admin)===0) {
                const boto=document.createElement('button'); boto.textContent='Eliminar';
                boto.addEventListener('click',async()=>{
                    if (!confirm('Eliminar aquest usuari?')) return;
                    try {
                        await peticio('index.php?accio=eliminar-usuari',{method:'POST',body:new URLSearchParams({id:u.id,csrf_token:document.querySelector('#csrf-admin').value})});
                        await carregarUsuaris();
                    } catch(e) { estat.textContent=e.message; }
                }); cell.append(boto);
            }
        }
        estat.textContent='Usuaris carregats: '+dades.users.length;
    } catch(e) { estat.textContent=e.message; }
}
carregarUsuaris();
