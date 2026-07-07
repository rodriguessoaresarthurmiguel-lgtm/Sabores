<?php
    session_start();

    require_once '../src/controllers/controller_r.php';

    $page = $_GET['page'] ?? 'home';

    switch($page){
        case 'home':

            $controler = new controladoraFeed();
            $dadosFeed = $controler->exibirFeed();

            include '../src/views/home.php';
        break;

        case 'logar':
            require_once '../src/models/model_login.php';
            $user = new userAccess();
            $user->login();
        break;

        case 'adicionar_receita':
            header('Content-Type: application/json');

            if (!isset($_SESSION['usuario'])) {
                http_response_code(401);
                echo json_encode(['erro' => 'Faça login para adicionar uma receita.']);
                exit();
            }

            $dadosRecebidos = file_get_contents('php://input');
            $dados = json_decode($dadosRecebidos, true);

            if (!is_array($dados) || empty($dados)) {
                $dados = $_POST;
            }

            $dados['usuario_id'] = $_SESSION['usuario']['id'] ?? '';
            $controler = new controladoraFeed();
            $resultado = $controler->adicionarReceita($dados);

            if ($resultado['sucesso']) {
                echo json_encode(['sucesso' => $resultado['mensagem'] ?? 'Receita cadastrada com sucesso.']);
            } else {
                http_response_code(400);
                echo json_encode(['erro' => $resultado['erro'] ?? 'Não foi possível salvar a receita.']);
            }
            exit();
        break;

        case 'curtir':
            header('Content-Type: application/json');

            if (!isset($_SESSION['usuario'])) {
                http_response_code(401);
                echo json_encode(['erro' => 'Faça login para curtir uma receita.']);
                exit();
            }

            $dadosRecebidos = file_get_contents('php://input');
            $dados = json_decode($dadosRecebidos, true);
            $dados['usuario_id'] = $_SESSION['usuario']['id'] ?? '';

            $controler = new controladoraFeed();
            $resultado = $controler->curtirReceita($dados);

            if ($resultado['sucesso']) {
                echo json_encode(['sucesso' => $resultado['mensagem'] ?? 'Curtida registrada.', 'likes' => $resultado['likes'] ?? 0, 'curtida_ativa' => $resultado['curtida_ativa'] ?? false]);
            } else {
                http_response_code(400);
                echo json_encode(['erro' => $resultado['erro'] ?? 'Não foi possível registrar a curtida.']);
            }
            exit();
        break;

        case 'comentar':
            header('Content-Type: application/json');

            if (!isset($_SESSION['usuario'])) {
                http_response_code(401);
                echo json_encode(['erro' => 'Faça login para comentar uma receita.']);
                exit();
            }

            $dadosRecebidos = file_get_contents('php://input');
            $dados = json_decode($dadosRecebidos, true);
            $dados['usuario_id'] = $_SESSION['usuario']['id'] ?? '';

            $controler = new controladoraFeed();
            $resultado = $controler->adicionarComentario($dados);

            if ($resultado['sucesso']) {
                echo json_encode([
                    'sucesso' => $resultado['mensagem'] ?? 'Comentário enviado.',
                    'comentarios' => $resultado['comentarios'] ?? 0,
                    'comentario' => $resultado['comentario'] ?? null,
                ]);
            } else {
                http_response_code(400);
                echo json_encode(['erro' => $resultado['erro'] ?? 'Não foi possível salvar o comentário.']);
            }
            exit();
        break;

        case 'remover_comentario':
            header('Content-Type: application/json');

            if (!isset($_SESSION['usuario'])) {
                http_response_code(401);
                echo json_encode(['erro' => 'Faça login para apagar um comentário.']);
                exit();
            }

            $dadosRecebidos = file_get_contents('php://input');
            $dados = json_decode($dadosRecebidos, true);
            $dados['usuario_id'] = $_SESSION['usuario']['id'] ?? '';

            $controler = new controladoraFeed();
            $resultado = $controler->removerComentario($dados);

            if ($resultado['sucesso']) {
                echo json_encode(['sucesso' => $resultado['mensagem'] ?? 'Comentário removido.', 'comentarios' => $resultado['comentarios'] ?? 0]);
            } else {
                http_response_code(400);
                echo json_encode(['erro' => $resultado['erro'] ?? 'Não foi possível remover o comentário.']);
            }
            exit();
        break;

        case 'logout':
            session_destroy();
            session_start();
            header('Location: index.php?page=home');
            exit();
        break;
    }
?> 

