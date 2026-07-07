<?php
    // O arquivo de usuários fica na raiz do projeto, fora de src/models.
    require_once __DIR__ . '/../../config/database.php';

    class userAccess{
        public function login(){
            $dados_recebidos = file_get_contents('php://input');
            $input = json_decode($dados_recebidos, true);

            $nome = trim($input['nome'] ?? '');
            $senha = trim($input['senha'] ?? '');

            header('Content-Type: application/json');

            if(empty($nome) || empty($senha)){
                http_response_code(400);
                echo json_encode(['erro' => 'Nome e senha são obrigatórios.']);
                exit();
            }

            $csvPath = __DIR__ . '/../../usuarios.csv';
            if(!file_exists($csvPath)){
                http_response_code(500);
                echo json_encode(['erro' => 'Arquivo de usuários não encontrado.']);
                exit();
            }

            $usuarioValido = null;
            if (($handle = fopen($csvPath, 'r')) !== false) {
                $header = fgetcsv($handle);
                while (($row = fgetcsv($handle)) !== false) {
                    if (count($row) < 6) {
                        continue;
                    }

                    $indiceUsuario = 3; // 'nome_usuario'
                    $indiceSenha = 5;   // 'senha'

                    $usuarioCsv = trim($row[$indiceUsuario]);
                    $senhaCsv = trim($row[$indiceSenha]);

                    if ($usuarioCsv === $nome && $senhaCsv === $senha) {
                        $usuarioValido = [
                            'id' => $row[0],
                            'nome' => trim($row[1]),
                            'email' => trim($row[2]),
                            'nome_usuario' => $usuarioCsv,
                            'imagem' => trim($row[4]),
                        ];
                        break;
                    }
                }
                fclose($handle);
            }

            if (!$usuarioValido) {
                http_response_code(401);
                echo json_encode(['erro' => 'Usuário ou senha inválidos.']);
                exit();
            }

            $_SESSION['usuario'] = $usuarioValido;
            echo json_encode(['sucesso' => 'Login efetuado com sucesso.']);
            exit();
        }
    }
?>