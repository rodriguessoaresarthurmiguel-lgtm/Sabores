<?php
    require_once __DIR__ . '/../models/model_r.php';

    class controladoraFeed{
        public function exibirFeed(){
            $limitepagina = 4;

            $paginaAtual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
            $filtro = isset($_GET['filtro']) ? trim($_GET['filtro']) : '';

            if($paginaAtual < 1) $paginaAtual = 1;

            $offset = ($paginaAtual - 1) * $limitepagina;

            $totalReceitas = recipe::getTotalReceitasCsv($filtro);
            $totalPaginas = max(1, (int) ceil($totalReceitas / $limitepagina));

            return [
                'receitas' => recipe::getReceitasFormatadas($limitepagina, $offset, $filtro),
                'estatisticas' => [
                    'total_receitas' => $totalReceitas,
                    'total_porcoes' => recipe::getTotalPorcoes($filtro),
                ],
                'total_paginas' => $totalPaginas,
                'pagina_atual' => $paginaAtual,
                'filtro' => $filtro,
                'empresa' => recipe::getEmpresaData(),
            ];
        }

        public function adicionarReceita($dados){
            return recipe::adicionarReceita($dados);
        }

        public function curtirReceita($dados){
            return recipe::curtirReceita($dados);
        }

        public function adicionarComentario($dados){
            return recipe::adicionarComentario($dados);
        }

        public function removerComentario($dados){
            return recipe::removerComentario($dados);
        }
    }
?>