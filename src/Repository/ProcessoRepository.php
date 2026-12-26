<?php

namespace App\Repository;

use App\Entity\Processo;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Processo>
 */
class ProcessoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processo::class);
    }

    /**
     * @return Processo[]
     */
    public function buscarParaRelatorio(int $comarcaId, string $situacao, string $dataInicio, string $dataFim): array
    {
        $qb = $this->createQueryBuilder('p')
            ->innerJoin('p.serventia', 's')->addSelect('s')
            ->innerJoin('s.comarca', 'c')->addSelect('c')
            ->orderBy('p.dataDistribuicao', 'DESC');

        if ($comarcaId > 0) {
            $qb->andWhere('c.id = :comarca')->setParameter('comarca', $comarcaId);
        }

        if ($situacao !== '') {
            $qb->andWhere('p.situacao = :situacao')->setParameter('situacao', $situacao);
        }

        if ($dataInicio !== '') {
            $qb->andWhere('p.dataDistribuicao >= :inicio')->setParameter('inicio', $dataInicio);
        }

        if ($dataFim !== '') {
            $qb->andWhere('p.dataDistribuicao <= :fim')->setParameter('fim', $dataFim);
        }

        return $qb->getQuery()->getResult();
    }
}
