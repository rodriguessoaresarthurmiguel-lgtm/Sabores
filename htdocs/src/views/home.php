<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabores - Compartilhando Receitas</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/login.css">
    <script>
        window.SABORES_AUTH = {
            logado: <?= !empty($_SESSION['usuario']) ? 'true' : 'false' ?>
        };
    </script>
    <script defer src="js/receitas.js"></script>
</head>

<?php
    $usuarioLogado = $_SESSION['usuario'] ?? null;
?>
<body data-usuario-logado="<?= $usuarioLogado ? '1' : '0' ?>">
<?php
    $receitas = $dadosFeed['receitas'] ?? [];
    $estatisticas = $dadosFeed['estatisticas'] ?? ['total_receitas' => 0, 'total_porcoes' => 0];
    $empresa = $dadosFeed['empresa'] ?? ['nome' => 'Sabores', 'logo' => 'img/Sabores.png'];
    $filtroAtual = $dadosFeed['filtro'] ?? '';
?>

    <div class="grid-container">

        <aside class="sidebar-perfil">
            <div class="perfil-conteudo">
                <img src="<?= htmlspecialchars($empresa['logo'] ?? 'img/Sabores.png', ENT_QUOTES, 'UTF-8') ?>" alt="Logo Sabores" class="logo-empresa">
                <h1 class="nome-empresa"><?= htmlspecialchars($empresa['nome'] ?? 'Sabores', ENT_QUOTES, 'UTF-8') ?></h1>

                <div class="status-empresa">
                    <p>Total de Receitas: <span class="qtd-receitas"><?= (int) $estatisticas['total_receitas'] ?></span></p>
                    <p>Total de Porções: <span class="qtd-porcoes"><?= (int) $estatisticas['total_porcoes'] ?></span></p>
                </div>

                <button type="button" class="btn-add-receita" <?= $usuarioLogado ? '' : 'disabled' ?> onclick="abrirModalReceita()">Adicionar Receita</button>
            </div>

            <footer class="rodape-perfil">
                <span class="copyright">Sabores - Copyright-2026</span>
                <div class="redes-sociais">

                     <a href="https://instagram.com.br" class="icone">
                        <img src="img/icones/instagram.svg" alt="Instagram" class="icon-rede">
                     </a>

                    <a href="https://x.com.br" class="icone">
                        <img src="img/icones/twitter.svg" alt="Twitter" class="icon-rede">
                    </a>

                    <a href="https://tiktok.com.br" class="icone">
                        <img src="img/icones/tiktok.svg" alt="TikTok" class="icon-rede">
                    </a>

                </div>
            </footer>
        </aside>

        <main class="conteudo-principal">
            
            <header class="header-main">
                <?php if($usuarioLogado): ?>
                    <div class="bem-vindo">Bem-vindo(a), <?= htmlspecialchars($usuarioLogado['nome'], ENT_QUOTES, 'UTF-8') ?></div>
                    <a href="index.php?page=logout" class="btn-login">Sair</a>
                <?php else: ?>
                    <button onclick="document.getElementById('viewlogin').showModal()" class="btn-login">Login</button>
                <?php endif; ?>
            </header>

            <section class="secao-filtros">
                <button type="button" class="btn-filtro <?= $filtroAtual === 'Entrada' ? 'ativo' : '' ?>" onclick="aplicarFiltro('Entrada')">Entrada</button>
                <button type="button" class="btn-filtro <?= $filtroAtual === 'Prato principal' ? 'ativo' : '' ?>" onclick="aplicarFiltro('Prato principal')">Prato Principal</button>
                <button type="button" class="btn-filtro <?= $filtroAtual === 'Sobremesa' ? 'ativo' : '' ?>" onclick="aplicarFiltro('Sobremesa')">Sobremesa</button>
            </section>

            <section class="lista-receitas">
                <?php if (!empty($receitas)): ?>
                    <?php foreach ($receitas as $receita): ?>
                        <article class="card-receita" data-tipo="<?= htmlspecialchars($receita['tipo_receita'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            <header class="autor-receita">
                                <img src="img/imagens_perfil/<?= htmlspecialchars($receita['imagem_usuario'] ?? 'usuario01.jpg', ENT_QUOTES, 'UTF-8') ?>" alt="Foto do Usuário" class="foto-usuario">
                                <span class="nome-usuario"><?= htmlspecialchars($receita['nome_usuario'] ?? 'Usuário Sabores', ENT_QUOTES, 'UTF-8') ?></span>
                            </header>

                            <div class="info-receita">
                                <h2 class="titulo-receita"><?= htmlspecialchars($receita['titulo_receita'] ?? 'Receita sem título', ENT_QUOTES, 'UTF-8') ?></h2>
                                <ul class="detalhes-lista">
                                    <li><strong>Tipo:</strong> <?= htmlspecialchars($receita['tipo_receita'] ?? 'Sem categoria', ENT_QUOTES, 'UTF-8') ?></li>
                                    <li>Custo Total: R$ <?= htmlspecialchars(number_format((float) ($receita['custo_total'] ?? 0), 2, ',', '.'), ENT_QUOTES, 'UTF-8') ?></li>
                                    <li>Tempo de Preparo: <?= htmlspecialchars($receita['tempo_preparo_minutos'] ?? 0, ENT_QUOTES, 'UTF-8') ?> min</li>
                                    <li>Rendimento: <?= htmlspecialchars($receita['rendimento_porcoes'] ?? 0, ENT_QUOTES, 'UTF-8') ?> porções</li>
                                    <li>Postado em: <time><?= htmlspecialchars($receita['data_formatada'] ?? ($receita['criado_em'] ?? 'Sem data'), ENT_QUOTES, 'UTF-8') ?></time></li>
                                </ul>
                                <p class="texto-receita"><strong>Ingredientes:</strong> <?= htmlspecialchars($receita['ingredientes'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                <p class="texto-receita"><strong>Modo de preparo:</strong> <?= htmlspecialchars($receita['modo_preparo'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            </div>

                            <footer class="interacoes-receita">
                                <button type="button" class="btn-interacao <?= (!empty($receita['curtida_ativa']) ? 'curtida-ativa' : '') ?>" data-acao="curtir" data-receita-id="<?= (int) $receita['id'] ?>" data-curtida-ativa="<?= !empty($receita['curtida_ativa']) ? '1' : '0' ?>" aria-pressed="<?= !empty($receita['curtida_ativa']) ? 'true' : 'false' ?>">
                                    <img src="img/icones/coracao.svg" alt="Curtir" class="icon-interacao">
                                    <span class="contador-likes"><?= (int) ($receita['likes'] ?? 0) ?></span>
                                </button>
                                <button type="button" class="btn-interacao btn-comentario" data-acao="comentario" data-receita-id="<?= (int) $receita['id'] ?>">
                                    <img src="img/icones/comentario.svg" alt="Comentar" class="icon-interacao">
                                    <span class="contador-comentarios"><?= (int) ($receita['comentarios'] ?? 0) ?></span>
                                </button>
                            </footer>

                            <div class="sessao-comentarios" data-receita-id="<?= (int) $receita['id'] ?>">
                                <div class="lista-comentarios">
                                    <?php if (!empty($receita['comentarios_lista'])): ?>
                                        <?php foreach ($receita['comentarios_lista'] as $comentario): ?>
                                            <article class="comentario-item" data-comentario-id="<?= (int) ($comentario['id'] ?? 0) ?>" data-receita-id="<?= (int) $receita['id'] ?>">
                                                <div class="comentario-cabecalho">
                                                    <strong class="comentario-autor"><?= htmlspecialchars($comentario['nome_usuario'] ?? 'Usuário Sabores', ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <?php if (!empty($usuarioLogado) && (string) ($comentario['usuario_id'] ?? '') === (string) $usuarioLogado['id']): ?>
                                                        <button type="button" class="btn-remover-comentario" data-comentario-id="<?= (int) ($comentario['id'] ?? 0) ?>" data-receita-id="<?= (int) $receita['id'] ?>">Apagar</button>
                                                    <?php endif; ?>
                                                </div>
                                                <p class="comentario-texto"><?= htmlspecialchars($comentario['texto'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                                <time class="comentario-data"><?= htmlspecialchars($comentario['data_formatada'] ?? '', ENT_QUOTES, 'UTF-8') ?></time>
                                            </article>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="comentario-vazio">Ainda não há comentários nesta receita.</p>
                                    <?php endif; ?>
                                </div>

                                <form class="form-comentario" data-receita-id="<?= (int) $receita['id'] ?>">
                                    <textarea name="comentario" placeholder="Escreva um comentário..."></textarea>
                                    <button type="submit">Enviar</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <article class="card-receita vazio">
                        <h2 class="titulo-receita">Nenhuma receita cadastrada ainda</h2>
                        <p class="texto-receita">Seja o primeiro(a) a compartilhar uma delícia com a comunidade Sabores.</p>
                    </article>
                <?php endif; ?>
            </section>

            <nav class="paginacao">
                <?php for ($i = 1; $i <= ($dadosFeed['total_paginas'] ?? 1); $i++): ?>
                    <a class="btn-pag-item <?= ($i === ($dadosFeed['pagina_atual'] ?? 1)) ? 'ativo' : '' ?>" href="index.php?page=home&pagina=<?= $i ?>&filtro=<?= urlencode($filtroAtual) ?>"><?= $i ?></a>
                <?php endfor; ?>
            </nav>

        </main>

    </div>

    <dialog id="viewReceita" class="modal-receita">
        <div class="top-bar-modal">
            <h3>Adicionar Receita</h3>
            <a href="#" onclick="fecharModalReceita(); return false;">
                <img src="img/icones/x.svg" alt="Fechar" class="icon-fechar">
            </a>
        </div>

        <form id="formReceita" class="form-receita">
            <p class="texto-ajuda">A receita será vinculada ao usuário autenticado e salva no arquivo CSV do sistema.</p>

            <label for="tipo_receita">Tipo de receita</label>
            <select id="tipo_receita" name="tipo_receita" required>
                <option value="">Selecione</option>
                <option value="Entrada">Entrada</option>
                <option value="Prato principal">Prato principal</option>
                <option value="Sobremesa">Sobremesa</option>
            </select>

            <label for="titulo_receita">Título da receita</label>
            <input type="text" id="titulo_receita" name="titulo_receita" required>

            <label for="ingredientes">Ingredientes</label>
            <textarea id="ingredientes" name="ingredientes" required></textarea>

            <label for="modo_preparo">Modo de preparo</label>
            <textarea id="modo_preparo" name="modo_preparo" required></textarea>

            <label for="custo_total">Custo total</label>
            <input type="number" step="0.01" min="0" id="custo_total" name="custo_total" value="0">

            <label for="tempo_preparo_minutos">Tempo de preparo (min)</label>
            <input type="number" min="0" id="tempo_preparo_minutos" name="tempo_preparo_minutos" value="0">

            <label for="rendimento_porcoes">Rendimento (porções)</label>
            <input type="number" min="0" id="rendimento_porcoes" name="rendimento_porcoes" value="0">

            <div class="btn-actions">
                <button type="button" class="btn-cancel" onclick="fecharModalReceita()">Cancelar</button>
                <button type="submit" class="btn-submit">Salvar Receita</button>
            </div>

            <div id="mensagem-receita"></div>
        </form>
    </dialog>

    <?php include __DIR__ . '/login.html'; ?>

</body>
</html>
