function confirmarExclusao(nome, url) {
    document.getElementById('modal-titulo').textContent = nome;
    document.getElementById('modal-form').setAttribute('action', url);
    document.getElementById('modal-excluir').classList.add('active');
}

function fecharModal(id) {
    document.getElementById(id).classList.remove('active');
}

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('[data-excluir]').forEach(btn => {
        btn.addEventListener('click', () => confirmarExclusao(btn.dataset.nome, btn.dataset.excluir));
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) overlay.classList.remove('active');
        });
    });

    document.querySelectorAll('input[type=file][data-preview]').forEach(input => {
        input.addEventListener('change', () => {
            const box = document.getElementById(input.dataset.preview);
            const arq = input.files[0];
            if (box && arq) {
                box.innerHTML = `<img src="${URL.createObjectURL(arq)}" alt="Prévia">`;
            }
        });
    });

    const selStatus = document.getElementById('status');
    const formStatus = document.getElementById('form-status');
    if (selStatus && formStatus) {
        formStatus.addEventListener('submit', ev => {
            if (selStatus.value === 'cancelado' && selStatus.dataset.atual !== 'cancelado') {
                if (!confirm('Cancelar este pedido? Os jogos voltam para o estoque e o pedido não poderá ser reaberto.')) {
                    ev.preventDefault();
                }
            }
        });
    }

    iniciarFormPedido();
    desenharGrafico();
});

function iniciarFormPedido() {
    const form = document.getElementById('form-pedido');
    if (!form) return;

    const tbody = document.querySelector('#tabela-itens tbody');
    const modelo = tbody.querySelector('.linha-item').cloneNode(true);

    function recalcular() {
        let total = 0;
        tbody.querySelectorAll('.linha-item').forEach(linha => {
            const opt = linha.querySelector('.sel-game').selectedOptions[0];
            const qtdInput = linha.querySelector('.qtd-item');
            const estoque = parseInt(opt.dataset.estoque || 0);
            if (estoque > 0) qtdInput.max = estoque;

            const sub = parseFloat(opt.dataset.preco || 0) * (parseInt(qtdInput.value) || 0);
            linha.querySelector('.subtotal-item').textContent = formatarReal(sub);
            total += sub;
        });
        document.getElementById('total-pedido').textContent = formatarReal(total);
    }

    document.getElementById('btn-add-item').addEventListener('click', () => {
        tbody.appendChild(modelo.cloneNode(true));
        recalcular();
    });

    tbody.addEventListener('input', recalcular);
    tbody.addEventListener('change', recalcular);
    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('btn-remover-item') && tbody.rows.length > 1) {
            e.target.closest('tr').remove();
            recalcular();
        }
    });

    form.addEventListener('submit', ev => {
        const escolhidos = [...tbody.querySelectorAll('.sel-game')].filter(s => s.value);
        if (!escolhidos.length) {
            alert('Escolha pelo menos um jogo.');
            ev.preventDefault();
            return;
        }
        for (const linha of tbody.querySelectorAll('.linha-item')) {
            const opt = linha.querySelector('.sel-game').selectedOptions[0];
            const qtd = parseInt(linha.querySelector('.qtd-item').value) || 0;
            if (opt.value && qtd > parseInt(opt.dataset.estoque)) {
                alert(`Só temos ${opt.dataset.estoque} unidade(s) de um dos jogos escolhidos.`);
                ev.preventDefault();
                return;
            }
        }
    });

    recalcular();
}

function desenharGrafico() {
    const canvas = document.getElementById('grafico-vendas');
    if (!canvas) return;

    const rotulos = JSON.parse(canvas.dataset.rotulos);
    const valores = JSON.parse(canvas.dataset.valores);

    canvas.width = canvas.parentElement.clientWidth;
    const ctx = canvas.getContext('2d');
    const w = canvas.width, h = canvas.height;
    const margem = { topo: 20, base: 28, esq: 10, dir: 10 };
    const maior = Math.max(...valores, 1);

    const larguraArea = w - margem.esq - margem.dir;
    const alturaArea = h - margem.topo - margem.base;
    const passo = larguraArea / valores.length;
    const larguraBarra = passo * 0.55;

    ctx.font = '11px Segoe UI, sans-serif';
    ctx.textAlign = 'center';

    ctx.strokeStyle = 'rgba(255,255,255,0.06)';
    for (let i = 0; i <= 4; i++) {
        const y = margem.topo + alturaArea * i / 4;
        ctx.beginPath();
        ctx.moveTo(margem.esq, y);
        ctx.lineTo(w - margem.dir, y);
        ctx.stroke();
    }

    valores.forEach((v, i) => {
        const alturaBarra = alturaArea * v / maior;
        const x = margem.esq + passo * i + (passo - larguraBarra) / 2;
        const y = margem.topo + alturaArea - alturaBarra;

        ctx.fillStyle = '#ee7371';
        ctx.fillRect(x, y, larguraBarra, alturaBarra);

        ctx.fillStyle = '#b6aeb6';
        ctx.fillText(rotulos[i], x + larguraBarra / 2, h - 8);

        if (v > 0) {
            ctx.fillStyle = '#f4eeef';
            ctx.fillText('R$ ' + Math.round(v).toLocaleString('pt-BR'), x + larguraBarra / 2, y - 5);
        }
    });
}

window.addEventListener('resize', desenharGrafico);

const menuEquipe = document.getElementById('abrir-menu');
if (menuEquipe) {
    function mostrarMenu(aberto) {
        document.body.classList.toggle('menu-aberto', aberto);
        menuEquipe.setAttribute('aria-expanded', String(aberto));
    }
    menuEquipe.addEventListener('click', () => mostrarMenu(menuEquipe.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuEquipe.getAttribute('aria-expanded') === 'true') {
            mostrarMenu(false);
            menuEquipe.focus();
        }
    });
    document.addEventListener('click', (event) => {
        if (!event.target.closest('#menu-equipe, #abrir-menu')) mostrarMenu(false);
    });
}
