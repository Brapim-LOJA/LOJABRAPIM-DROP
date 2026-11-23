// Depoimentos rodando: 3 por vez no computador, 1 no celular, troca a cada 5s
import wixWindow from 'wix-window-frontend';

const INTERVALO_MS = 5000;
const FADE_MS = 300;

$w.onReady(function () {
  const ds = $w('#depoimentosDataset');
  const lista = $w('#repeaterDepoimentos');

  let timer = null;
  let trocando = false;
  let pausado = false;

  ds.onReady(async () => {
    if (wixWindow.formFactor === 'Mobile') {
      await ds.setPageSize(1);
    }

    // Sem paginação possível (poucos depoimentos): não precisa girar
    if (ds.getTotalCount() <= ds.getPageSize()) return;

    async function proximo() {
      if (trocando || pausado) return;
      trocando = true;
      try {
        await lista.hide('fade', { duration: FADE_MS });
        if (ds.hasNextPage()) await ds.nextPage();
        else await ds.loadPage(1);
      } catch (err) {
        console.error('Erro ao trocar depoimentos:', err);
      } finally {
        // sempre reexibe, mesmo se der erro
        lista.show('fade', { duration: FADE_MS });
        trocando = false;
      }
    }

    function iniciar() {
      if (timer) return;
      timer = setInterval(proximo, INTERVALO_MS);
    }

    function parar() {
      clearInterval(timer);
      timer = null;
    }

    // Pausa quando o usuário passa o mouse (desktop)
    lista.onMouseIn(() => { pausado = true; });
    lista.onMouseOut(() => { pausado = false; });

    iniciar();
  });
});