function estaLogado() {
    return window.SABORES_AUTH && window.SABORES_AUTH.logado === true;
}

function abrirModalReceita() {
    if (!estaLogado()) {
        mostrarLoginModal();
        return;
    }

    const modal = document.getElementById('viewReceita');
    if (modal) {
        modal.showModal();
    }
}

function fecharModalReceita() {
    const modal = document.getElementById('viewReceita');
    const form = document.getElementById('formReceita');
    const msg = document.getElementById('mensagem-receita');

    if (modal) {
        modal.close();
    }

    if (form) {
        form.reset();
    }

    if (msg) {
        msg.textContent = '';
        msg.className = '';
    }
}

function mostrarLoginModal() {
    const modal = document.getElementById('viewlogin');
    if (modal) {
        modal.showModal();
    }
}

function aplicarFiltro(filtro) {
    if (!estaLogado()) {
        mostrarLoginModal();
        return;
    }

    window.location.href = 'index.php?page=home&pagina=1&filtro=' + encodeURIComponent(filtro);
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formReceita');
    const msg = document.getElementById('mensagem-receita');
    const usuarioLogado = estaLogado();

    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!estaLogado()) {
                mostrarLoginModal();
                return;
            }

            const dados = Object.fromEntries(new FormData(form).entries());

            msg.textContent = 'Salvando receita...';
            msg.className = 'msg_sucesso';

            try {
                const response = await fetch('index.php?page=adicionar_receita', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(dados),
                });

                const resultado = await response.json().catch(() => ({}));

                if (!response.ok) {
                    msg.textContent = resultado.erro || 'Não foi possível salvar a receita.';
                    msg.className = 'msg_erro';
                    return;
                }

                msg.textContent = resultado.sucesso || 'Receita cadastrada com sucesso.';
                msg.className = 'msg_sucesso';
                setTimeout(() => {
                    fecharModalReceita();
                    window.location.reload();
                }, 800);
            } catch (erro) {
                msg.textContent = 'Erro de rede ao salvar a receita.';
                msg.className = 'msg_erro';
                console.error(erro);
            }
        });
    }

    document.querySelectorAll('.btn-interacao[data-acao="curtir"]').forEach((botao) => {
        botao.addEventListener('click', async () => {
            if (!estaLogado()) {
                mostrarLoginModal();
                return;
            }

            const receitaId = botao.getAttribute('data-receita-id');
            const contador = botao.querySelector('.contador-likes');

            try {
                const response = await fetch('index.php?page=curtir', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ receita_id: receitaId }),
                });

                const resultado = await response.json().catch(() => ({}));
                if (contador) {
                    contador.textContent = resultado.likes ?? contador.textContent;
                }

                if (resultado && Object.prototype.hasOwnProperty.call(resultado, 'curtida_ativa')) {
                    const ativa = Boolean(resultado.curtida_ativa);
                    botao.setAttribute('data-curtida-ativa', ativa ? '1' : '0');
                    botao.setAttribute('aria-pressed', ativa ? 'true' : 'false');
                    botao.classList.toggle('curtida-ativa', ativa);
                }
            } catch (erro) {
                console.error(erro);
            }
        });
    });

    document.querySelectorAll('.btn-interacao[data-acao="comentario"]').forEach((botao) => {
        botao.addEventListener('click', () => {
            if (!estaLogado()) {
                mostrarLoginModal();
                return;
            }

            const receitaId = botao.getAttribute('data-receita-id');
            const sessao = document.querySelector('.sessao-comentarios[data-receita-id="' + receitaId + '"]');
            if (sessao) {
                sessao.classList.toggle('ativo');
            }
        });
    });

    document.querySelectorAll('.btn-remover-comentario').forEach((botao) => {
        botao.addEventListener('click', async () => {
            if (!estaLogado()) {
                mostrarLoginModal();
                return;
            }

            const comentarioId = botao.getAttribute('data-comentario-id');
            const receitaId = botao.getAttribute('data-receita-id');
            const item = document.querySelector('.comentario-item[data-comentario-id="' + comentarioId + '"][data-receita-id="' + receitaId + '"]');
            const contador = document.querySelector('.btn-interacao[data-acao="comentario"][data-receita-id="' + receitaId + '"] .contador-comentarios');
            const lista = item?.closest('.lista-comentarios');

            try {
                const response = await fetch('index.php?page=remover_comentario', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ comentario_id: comentarioId, receita_id: receitaId }),
                });

                const resultado = await response.json().catch(() => ({}));
                if (response.ok && item) {
                    item.remove();
                    if (contador) {
                        contador.textContent = resultado.comentarios ?? contador.textContent;
                    }
                    if (lista && !lista.querySelector('.comentario-item')) {
                        const vazio = document.createElement('p');
                        vazio.className = 'comentario-vazio';
                        vazio.textContent = 'Ainda não há comentários nesta receita.';
                        lista.appendChild(vazio);
                    }
                }
            } catch (erro) {
                console.error(erro);
            }
        });
    });

    document.querySelectorAll('.form-comentario').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!estaLogado()) {
                mostrarLoginModal();
                return;
            }

            const receitaId = form.getAttribute('data-receita-id');
            const textarea = form.querySelector('textarea');
            const contador = document.querySelector('.btn-interacao[data-acao="comentario"][data-receita-id="' + receitaId + '"] .contador-comentarios');
            const lista = form.closest('.sessao-comentarios')?.querySelector('.lista-comentarios');

            if (!textarea || !textarea.value.trim()) {
                return;
            }

            try {
                const response = await fetch('index.php?page=comentar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ receita_id: receitaId, comentario: textarea.value.trim() }),
                });

                const resultado = await response.json().catch(() => ({}));
                if (contador) {
                    contador.textContent = resultado.comentarios ?? contador.textContent;
                }

                if (lista && resultado && resultado.comentario) {
                    const comentario = document.createElement('article');
                    comentario.className = 'comentario-item';
                    comentario.innerHTML = `
                        <strong class="comentario-autor">${resultado.comentario.nome_usuario || 'Você'}</strong>
                        <p class="comentario-texto">${resultado.comentario.texto || ''}</p>
                        <time class="comentario-data">${resultado.comentario.data_formatada || 'Agora'}</time>
                    `;
                    lista.appendChild(comentario);
                    const vazio = lista.querySelector('.comentario-vazio');
                    if (vazio) {
                        vazio.remove();
                    }
                }

                form.reset();
                form.closest('.sessao-comentarios')?.classList.add('ativo');
            } catch (erro) {
                console.error(erro);
            }
        });
    });
});
