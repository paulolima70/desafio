<?php

namespace App\Controller;

use App\Repository\ComarcaRepository;
use App\Repository\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RelatorioController extends AbstractController
{
    #[Route('/relatorio', name: 'app_relatorio')]
    public function index(
        Request $request,
        ProcessoRepository $processoRepository,
        ComarcaRepository $comarcaRepository,
    ): Response {
        $filtros = [
            'comarca' => (int) $request->query->get('comarca', ''),
            'situacao' => (string) $request->query->get('situacao', ''),
            'inicio' => (string) $request->query->get('inicio', ''),
            'fim' => (string) $request->query->get('fim', ''),
        ];

        $processos = $processoRepository->buscarParaRelatorio(
            $filtros['comarca'],
            $filtros['situacao'],
            $filtros['inicio'],
            $filtros['fim'],
        );

        return $this->render('relatorio/index.html.twig', [
            'processos' => $processos,
            'filtros' => $filtros,
            'comarcas' => $comarcaRepository->findBy([], ['nome' => 'ASC']),
        ]);
    }
}
