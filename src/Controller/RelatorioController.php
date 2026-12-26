<?php

namespace App\Controller;

use App\Repository\ComarcaRepository;
use App\Repository\ProcessoRepository;
use App\Service\PdfService;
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
        PdfService $pdfService,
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

        // Se o pedido foi de PDF, devolve o documento em vez da tela
        if ($request->query->get('formato') === 'pdf') {
            $html = $this->renderView('relatorio/pdf.html.twig', [
                'processos' => $processos,
            ]);

            return new Response($pdfService->gerar($html), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="relatorio.pdf"',
            ]);
        }

        return $this->render('relatorio/index.html.twig', [
            'processos' => $processos,
            'filtros' => $filtros,
            'comarcas' => $comarcaRepository->findBy([], ['nome' => 'ASC']),
        ]);
    }
}
