
import wixWindow from 'wix-window-frontend';

// ==========================================
// BRAPIM | CARROSSEL DE DEPOIMENTOS
// ==========================================

const CONFIG = {
  INTERVALO: 5000,
  FADE: 300,
  DESKTOP: 3,
  MOBILE: 1
};

$w.onReady(async function () {
  const ds = $w('#depoimentosDataset');
  const lista = $w('#repeaterDepoimentos');
  const area = $w('#areaDepoimentos');

  let timer = null;
  let trocando = false;
  let pausado = false;
  let ativo = true;

  // Limpa o temporizador
  function limparTimer() {
    if (timer !== null) {
      clearTimeout(timer);
      timer = null;
    }
  }

  // Agenda a próxima troca
  function agendarProximo() {
    limparTimer();

    if (!ativo || pausado || trocando) return;

    timer = setTimeout(proximo, CONFIG.INTERVALO);
  }

  // Troca a página de depoimentos
  async function proximo() {
    if (!ativo || pausado || trocando) return;

    trocando = true;
    limparTimer();

    try {
      await lista.hide('fade', {
        duration: CONFIG.FADE
      });

      if (ds.hasNextPage()) {
        await ds.nextPage();
      } else {
        await ds.loadPage(1);
      }

    } catch (erro) {
      console.error(
        'BRAPIM | Erro ao trocar depoimentos:',
        erro
      );

    } finally {
      try {
        await lista.show('fade', {
          duration: CONFIG.FADE
        });
      } catch (erro) {
        console.error(
          'BRAPIM | Erro na animação:',
          erro
        );
      }

      trocando = false;
      agendarProximo();
    }
  }

  // Inicialização
  try {
    // Aguarda o carregamento do CMS
    await new Promise(resolve => ds.onReady(resolve));

    // Define a quantidade por dispositivo
    const tamanhoPagina =
      wixWindow.formFactor === 'Mobile'
        ? CONFIG.MOBILE
        : CONFIG.DESKTOP;

    await ds.setPageSize(tamanhoPagina);

    // Sem depoimentos reais: esconde a seção inteira
    if (ds.getTotalCount() === 0) {
      ativo = false;
      area.collapse();
      return;
    }

    // Verifica se existem depoimentos suficientes
    if (ds.getTotalCount() <= tamanhoPagina) {
      return;
    }

    // Pausa ao entrar na seção
    area.onMouseIn(() => {
      pausado = true;
      limparTimer();
    });

    // Retoma ao sair da seção
    area.onMouseOut(() => {
      pausado = false;
      agendarProximo();
    });

    // Inicia a rotação automática
    agendarProximo();

  } catch (erro) {
    console.error(
      'BRAPIM | Falha na inicialização:',
      erro
    );
  }
});
