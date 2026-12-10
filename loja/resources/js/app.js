// Brapim - interações da loja (sem dependências)

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

// Menu mobile
$$('[data-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const target = document.getElementById(btn.dataset.toggle);
        const open = target.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', String(open));
    });
});

// Barra superior: alterna as frases
$$('[data-rotate]').forEach((el) => {
    const items = $$('[data-rotate-item]', el);
    if (items.length < 2) return;
    let i = 0;
    setInterval(() => {
        items[i].classList.add('hidden');
        i = (i + 1) % items.length;
        items[i].classList.remove('hidden');
    }, 4000);
});

// Carrossel de depoimentos: troca automática, pausa com o mouse em cima
$$('[data-carousel]').forEach((root) => {
    const track = $('[data-carousel-track]', root);
    const slides = $$('[data-carousel-slide]', root);
    const dots = $('[data-carousel-dots]', root);
    if (!track || slides.length === 0) return;

    let page = 0;
    let timer = null;
    const perView = () => (window.matchMedia('(min-width: 1024px)').matches ? 3 : window.matchMedia('(min-width: 640px)').matches ? 2 : 1);
    const pages = () => Math.max(1, Math.ceil(slides.length / perView()));

    const render = () => {
        page = Math.min(page, pages() - 1);
        track.style.transform = `translateX(-${page * 100}%)`;
        if (dots) {
            dots.innerHTML = '';
            for (let p = 0; p < pages(); p++) {
                const b = document.createElement('button');
                b.type = 'button';
                b.setAttribute('aria-label', `Ir para página ${p + 1}`);
                b.className = `h-2 rounded-full transition-all ${p === page ? 'w-6 bg-brand' : 'w-2 bg-gray-300'}`;
                b.onclick = () => { page = p; render(); restart(); };
                dots.appendChild(b);
            }
        }
    };
    const next = () => { page = (page + 1) % pages(); render(); };
    const restart = () => {
        clearInterval(timer);
        if (pages() > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(next, 5000);
    };

    $('[data-carousel-prev]', root)?.addEventListener('click', () => { page = (page - 1 + pages()) % pages(); render(); restart(); });
    $('[data-carousel-next]', root)?.addEventListener('click', () => { next(); restart(); });
    root.addEventListener('mouseenter', () => clearInterval(timer));
    root.addEventListener('mouseleave', restart);
    window.addEventListener('resize', render);
    render();
    restart();
});

// Galeria da página de produto
$$('[data-gallery]').forEach((root) => {
    const main = $('[data-gallery-main]', root);
    $$('[data-gallery-thumb]', root).forEach((thumb) => {
        thumb.addEventListener('click', () => {
            main.src = thumb.dataset.galleryThumb;
            $$('[data-gallery-thumb]', root).forEach((t) => t.classList.remove('ring-2', 'ring-brand'));
            thumb.classList.add('ring-2', 'ring-brand');
        });
    });
});

// Seletor de quantidade
$$('[data-qty]').forEach((root) => {
    const input = $('input', root);
    const autosubmit = root.hasAttribute('data-qty-submit');
    const set = (v) => {
        const min = Number(input.min || 0);
        const max = Number(input.max || 99);
        input.value = Math.max(min, Math.min(max, v));
        if (autosubmit) input.form.submit();
    };
    $('[data-qty-minus]', root)?.addEventListener('click', () => set(Number(input.value) - 1));
    $('[data-qty-plus]', root)?.addEventListener('click', () => set(Number(input.value) + 1));
    if (autosubmit) input.addEventListener('change', () => input.form.submit());
});

// Máscaras simples
const masks = {
    cep: (v) => v.replace(/\D/g, '').slice(0, 8).replace(/(\d{5})(\d)/, '$1-$2'),
    cpf: (v) => v.replace(/\D/g, '').slice(0, 11).replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2'),
    phone: (v) => {
        const d = v.replace(/\D/g, '').slice(0, 11);
        return d.length > 10 ? d.replace(/(\d{2})(\d{5})(\d{0,4})/, '($1) $2-$3') : d.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3').replace(/[-\s(]+$/, '');
    },
};
$$('[data-mask]').forEach((input) => {
    const fn = masks[input.dataset.mask];
    if (!fn) return;
    input.value = fn(input.value);
    input.addEventListener('input', () => { input.value = fn(input.value); });
});

// Busca o endereço pelo CEP (ViaCEP)
$$('[data-cep]').forEach((input) => {
    const form = input.form;
    const fill = (name, value) => { const f = form.elements[name]; if (f && value) f.value = value; };
    input.addEventListener('input', async () => {
        const cep = input.value.replace(/\D/g, '');
        if (cep.length !== 8) return;
        try {
            input.classList.add('animate-pulse');
            const res = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
            const data = await res.json();
            if (data.erro) return;
            fill('street', data.logradouro);
            fill('district', data.bairro);
            fill('city', data.localidade);
            fill('state', data.uf);
            form.elements.address_number?.focus();
        } catch (e) {
            // sem internet ou API fora: o cliente preenche à mão
        } finally {
            input.classList.remove('animate-pulse');
        }
    });
});

// Atualiza o resumo do checkout conforme a forma de pagamento
$$('[data-checkout]').forEach((form) => {
    const update = () => {
        const method = form.querySelector('input[name="payment_method"]:checked')?.value;
        $$('[data-show-for]').forEach((el) => el.classList.toggle('hidden', el.dataset.showFor !== method));
    };
    form.addEventListener('change', update);
    update();
});

// Copiar chave PIX
$$('[data-copy]').forEach((btn) => {
    btn.addEventListener('click', async () => {
        await navigator.clipboard.writeText(btn.dataset.copy);
        const old = btn.textContent;
        btn.textContent = 'Copiado!';
        setTimeout(() => (btn.textContent = old), 2000);
    });
});

// Confirmação antes de excluir
$$('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
});

// Fecha avisos automaticamente
$$('[data-flash]').forEach((el) => {
    setTimeout(() => el.classList.add('opacity-0', '-translate-y-2'), 4500);
    setTimeout(() => el.remove(), 5000);
    $('[data-flash-close]', el)?.addEventListener('click', () => el.remove());
});
