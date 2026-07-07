<?php
    require_once __DIR__ . '/../../config/database.php';

    class recipe{
        private static function getReceitasPath(){
            return __DIR__ . '/../../receitas (1).csv';
        }

        private static function getUsuariosPath(){
            return __DIR__ . '/../../usuarios.csv';
        }

        private static function getCurtidasPath(){
            return __DIR__ . '/../../curtidas.csv';
        }

        private static function getComentariosPath(){
            return __DIR__ . '/../../comentarios.csv';
        }

        public static function getTotal_nf($filtro = ''){
            try{
                $pdo = getConnection();

                $sql = "SELECT COUNT(*) FROM receitas";
                $stmt = $pdo->query($sql);
                return (int) $stmt->fetchColumn();

            }catch(PDOException $e){
                return self::getTotalReceitasCsv($filtro);
            }
        }

        public static function getTotalReceitasCsv($filtro = ''){
            $total = 0;
            $csvPath = self::getReceitasPath();
            $tipoFiltrado = trim($filtro);

            if(!file_exists($csvPath)) return 0;

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) < 11) continue;
                    if ($tipoFiltrado !== '' && strtolower(trim($row[1])) !== strtolower($tipoFiltrado)) {
                        continue;
                    }
                    $total++;
                }
                fclose($handle);
            }

            return $total;
        }

        public static function getTotalPorcoes($filtro = ''){
            $total = 0;
            $csvPath = self::getReceitasPath();
            $tipoFiltrado = trim($filtro);

            if(!file_exists($csvPath)) return 0;

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) < 8) continue;
                    if ($tipoFiltrado !== '' && strtolower(trim($row[1])) !== strtolower($tipoFiltrado)) {
                        continue;
                    }
                    $total += (int) trim($row[7]);
                }
                fclose($handle);
            }

            return $total;
        }

        public static function getReceitasFormatadas($limitepagina = 4, $offset = 0, $filtro = ''){
            $receitas = [];
            $csvPath = self::getReceitasPath();
            $tipoFiltrado = trim($filtro);

            if(!file_exists($csvPath)) return $receitas;

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) < 11) continue;
                    if ($tipoFiltrado !== '' && strtolower(trim($row[1])) !== strtolower($tipoFiltrado)) {
                        continue;
                    }

                    $receita = [
                        'id' => trim($row[0]),
                        'tipo_receita' => trim($row[1]),
                        'titulo_receita' => trim($row[2]),
                        'ingredientes' => trim($row[3]),
                        'modo_preparo' => trim($row[4]),
                        'custo_total' => trim($row[5]),
                        'tempo_preparo_minutos' => trim($row[6]),
                        'rendimento_porcoes' => trim($row[7]),
                        'criado_em' => trim($row[8]),
                        'atualizado_em' => trim($row[9]),
                        'usuario_id' => trim($row[10]),
                    ];

                    $usuario = self::getUsuarioById($receita['usuario_id']);
                    $receita['nome_usuario'] = $usuario['nome'] ?? 'Usuário Sabores';
                    $receita['imagem_usuario'] = $usuario['imagem'] ?? 'usuario01.jpg';
                    $receita['nome_usuario_login'] = $usuario['nome_usuario'] ?? '';
                    $receita['data_formatada'] = self::formatarData($receita['criado_em']);
                    $usuarioId = '';
                    if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['usuario']['id'])) {
                        $usuarioId = (string) $_SESSION['usuario']['id'];
                    }
                    $receita['curtida_ativa'] = self::usuarioCurtiuReceita($usuarioId, $receita['id']);
                    $receita['likes'] = self::getTotalCurtidas($receita['id']);
                    $receita['comentarios'] = self::getTotalComentarios($receita['id']);
                    $receita['comentarios_lista'] = self::getComentariosReceita($receita['id']);
                    $receitas[] = $receita;
                }
                fclose($handle);
            }

            $receitas = array_reverse($receitas);
            return array_slice($receitas, $offset, $limitepagina);
        }

        public static function adicionarReceita($dados){
            $titulo = trim($dados['titulo_receita'] ?? '');
            $tipo = trim($dados['tipo_receita'] ?? '');
            $ingredientes = trim($dados['ingredientes'] ?? '');
            $modo = trim($dados['modo_preparo'] ?? '');
            $custo = trim($dados['custo_total'] ?? '0');
            $tempo = trim($dados['tempo_preparo_minutos'] ?? '0');
            $rendimento = trim($dados['rendimento_porcoes'] ?? '0');
            $usuarioId = trim($dados['usuario_id'] ?? '');

            if ($titulo === '' || $tipo === '' || $ingredientes === '' || $modo === '') {
                return ['sucesso' => false, 'erro' => 'Preencha todos os campos obrigatórios.'];
            }

            $csvPath = self::getReceitasPath();
            $novoId = 1;

            if (file_exists($csvPath) && ($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 1) {
                        $novoId = max($novoId, (int) trim($row[0]) + 1);
                    }
                }
                fclose($handle);
            }

            $agora = date('Y-m-d H:i:s');
            $linha = [
                $novoId,
                $tipo,
                $titulo,
                $ingredientes,
                $modo,
                number_format((float) $custo, 2, '.', ''),
                (int) $tempo,
                (int) $rendimento,
                $agora,
                $agora,
                $usuarioId
            ];

            if (($handle = fopen($csvPath, 'a')) !== false) {
                fputcsv($handle, $linha);
                fclose($handle);
                return ['sucesso' => true, 'mensagem' => 'Receita cadastrada com sucesso!'];
            }

            return ['sucesso' => false, 'erro' => 'Não foi possível salvar a receita.'];
        }

        public static function usuarioCurtiuReceita($usuarioId, $receitaId){
            $usuarioId = trim((string) $usuarioId);
            $receitaId = trim((string) $receitaId);

            if ($usuarioId === '' || $receitaId === '') {
                return false;
            }

            $csvPath = self::getCurtidasPath();
            if (!file_exists($csvPath)) {
                return false;
            }

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 2 && trim($row[0]) === $usuarioId && trim($row[1]) === $receitaId) {
                        fclose($handle);
                        return true;
                    }
                }
                fclose($handle);
            }

            return false;
        }

        public static function curtirReceita($dados){
            $usuarioId = trim($dados['usuario_id'] ?? '');
            $receitaId = trim($dados['receita_id'] ?? '');

            if ($usuarioId === '' || $receitaId === '') {
                return ['sucesso' => false, 'erro' => 'Dados incompletos para curtir.'];
            }

            $csvPath = self::getCurtidasPath();
            $linhas = [];
            $curtidaAtiva = false;

            if (file_exists($csvPath) && ($handle = fopen($csvPath, 'r')) !== false) {
                $header = fgetcsv($handle);
                if ($header === false) {
                    $header = ['usuario_id', 'receita_id', 'curtido_em'];
                }
                $linhas[] = $header;

                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 2 && trim($row[0]) === $usuarioId && trim($row[1]) === $receitaId) {
                        $curtidaAtiva = true;
                        continue;
                    }
                    $linhas[] = $row;
                }
                fclose($handle);
            } else {
                $linhas[] = ['usuario_id', 'receita_id', 'curtido_em'];
            }

            if ($curtidaAtiva) {
                $mensagem = 'Curtida removida com sucesso.';
                $curtidaAtiva = false;
            } else {
                $linhas[] = [$usuarioId, $receitaId, date('Y-m-d H:i:s')];
                $mensagem = 'Curtida registrada com sucesso.';
                $curtidaAtiva = true;
            }

            if (($handle = fopen($csvPath, 'w')) !== false) {
                foreach ($linhas as $linha) {
                    fputcsv($handle, $linha);
                }
                fclose($handle);
                return ['sucesso' => true, 'mensagem' => $mensagem, 'likes' => self::getTotalCurtidas($receitaId), 'curtida_ativa' => $curtidaAtiva];
            }

            return ['sucesso' => false, 'erro' => 'Não foi possível registrar a curtida.'];
        }

        public static function getComentariosReceita($receitaId){
            $receitaId = trim((string) $receitaId);
            $comentarios = [];
            $csvPath = self::getComentariosPath();

            if ($receitaId === '' || !file_exists($csvPath)) {
                return $comentarios;
            }

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) < 4) continue;
                    if (trim($row[2]) !== $receitaId) continue;

                    $usuario = self::getUsuarioById(trim($row[1]));
                    $comentarios[] = [
                        'id' => trim($row[0]),
                        'usuario_id' => trim($row[1]),
                        'texto' => trim($row[3]),
                        'criado_em' => trim($row[4]),
                        'nome_usuario' => $usuario['nome_usuario'] ?? $usuario['nome'] ?? 'Usuário Sabores',
                        'data_formatada' => self::formatarData(trim($row[4])),
                    ];
                }
                fclose($handle);
            }

            return array_reverse($comentarios);
        }

        public static function removerComentario($dados){
            $usuarioId = trim($dados['usuario_id'] ?? '');
            $comentarioId = trim($dados['comentario_id'] ?? '');
            $receitaId = trim($dados['receita_id'] ?? '');

            if ($usuarioId === '' || $comentarioId === '' || $receitaId === '') {
                return ['sucesso' => false, 'erro' => 'Dados incompletos para remover o comentário.'];
            }

            $csvPath = self::getComentariosPath();
            if (!file_exists($csvPath)) {
                return ['sucesso' => false, 'erro' => 'Comentário não encontrado.'];
            }

            $linhas = [];
            $removido = false;
            if (($handle = fopen($csvPath, 'r')) !== false) {
                $header = fgetcsv($handle);
                if ($header !== false) {
                    $linhas[] = $header;
                }
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 2 && trim($row[0]) === $comentarioId && trim($row[1]) === $usuarioId && trim($row[2]) === $receitaId) {
                        $removido = true;
                        continue;
                    }
                    $linhas[] = $row;
                }
                fclose($handle);
            }

            if (!$removido) {
                return ['sucesso' => false, 'erro' => 'Você só pode apagar seus próprios comentários.'];
            }

            if (($handle = fopen($csvPath, 'w')) !== false) {
                foreach ($linhas as $linha) {
                    fputcsv($handle, $linha);
                }
                fclose($handle);
                return ['sucesso' => true, 'mensagem' => 'Comentário removido com sucesso.', 'comentarios' => self::getTotalComentarios($receitaId)];
            }

            return ['sucesso' => false, 'erro' => 'Não foi possível remover o comentário.'];
        }

        public static function adicionarComentario($dados){
            $usuarioId = trim($dados['usuario_id'] ?? '');
            $receitaId = trim($dados['receita_id'] ?? '');
            $comentario = trim($dados['comentario'] ?? '');

            if ($usuarioId === '' || $receitaId === '' || $comentario === '') {
                return ['sucesso' => false, 'erro' => 'Preencha o comentário antes de enviar.'];
            }

            $csvPath = self::getComentariosPath();
            $novoId = 1;
            if (file_exists($csvPath) && ($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 1) {
                        $novoId = max($novoId, (int) trim($row[0]) + 1);
                    }
                }
                fclose($handle);
            }

            $linha = [$novoId, $usuarioId, $receitaId, $comentario, date('Y-m-d H:i:s')];
            if (($handle = fopen($csvPath, 'a')) !== false) {
                fputcsv($handle, $linha);
                fclose($handle);
                $usuario = self::getUsuarioById($usuarioId);
                return ['sucesso' => true, 'mensagem' => 'Comentário enviado com sucesso.', 'comentarios' => self::getTotalComentarios($receitaId), 'comentario' => [
                    'texto' => $comentario,
                    'nome_usuario' => $usuario['nome_usuario'] ?? $usuario['nome'] ?? 'Você',
                    'data_formatada' => self::formatarData(date('Y-m-d H:i:s')),
                ]];
            }

            return ['sucesso' => false, 'erro' => 'Não foi possível salvar o comentário.'];
        }

        public static function getTotalCurtidas($receitaId){
            $total = 0;
            $csvPath = self::getCurtidasPath();
            if(!file_exists($csvPath)) return $total;

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 2 && trim($row[1]) === (string) $receitaId) {
                        $total++;
                    }
                }
                fclose($handle);
            }

            return $total;
        }

        public static function getTotalComentarios($receitaId){
            $total = 0;
            $csvPath = self::getComentariosPath();
            if(!file_exists($csvPath)) return $total;

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 3 && trim($row[2]) === (string) $receitaId) {
                        $total++;
                    }
                }
                fclose($handle);
            }

            return $total;
        }

        public static function getEmpresaData(){
            $csvPath = self::getUsuariosPath();
            if(file_exists($csvPath) && ($handle = fopen($csvPath, 'r')) !== false) {
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) >= 2 && trim($row[0]) === '1') {
                        fclose($handle);
                        return [
                            'nome' => trim($row[1]) !== '' ? trim($row[1]) : 'Sabores',
                            'logo' => 'img/Sabores.png',
                        ];
                    }
                }
                fclose($handle);
            }

            return ['nome' => 'Sabores', 'logo' => 'img/Sabores.png'];
        }

        private static function getUsuarioById($id){
            $usuario = null;
            $csvPath = self::getUsuariosPath();

            if(!file_exists($csvPath)) return $usuario;

            if (($handle = fopen($csvPath, 'r')) !== false) {
                fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) < 6) continue;

                    if (trim($row[0]) === (string) $id) {
                        $usuario = [
                            'nome' => trim($row[1]),
                            'nome_usuario' => trim($row[3]),
                            'imagem' => self::getImagemUsuario((int) $id),
                        ];
                        break;
                    }
                }
                fclose($handle);
            }

            return $usuario;
        }

        private static function getImagemUsuario($id){
            $mapaImagens = [
                1 => 'usuario01.jpg',
                2 => 'usuario02.jpg',
                3 => 'usuario03.jpg',
                4 => 'usuario02.jpg',
                5 => 'usuario03.jpg',
            ];

            return $mapaImagens[$id] ?? 'usuario01.jpg';
        }

        private static function formatarData($valor){
            $data = trim($valor);
            if ($data === '') return 'Sem data';

            $dataAtual = DateTime::createFromFormat('Y-m-d H:i:s', $data);
            if ($dataAtual instanceof DateTime) {
                return $dataAtual->format('H:i - d/m/y');
            }

            return $data;
        }
    }
?>