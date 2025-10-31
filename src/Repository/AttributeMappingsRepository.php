<?php

namespace App\Repository;

use App\Entity\AttributeMappings;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<AttributeMappings>
 */
class AttributeMappingsRepository extends ServiceEntityRepository
{
    private $entityManager;
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AttributeMappings::class);
        $this->entityManager = $this->getEntityManager();
    }
    public function saveAttributeMappingData(array $attributeMapping)
    {
        $attributeMappingData = $this->findOneBy(['category' => $attributeMapping['Category'], 'externalAttribute' => $attributeMapping['Attributes']]);
        $attributeMappingInstance = !empty($attributeMappingData) ? $attributeMappingData : new AttributeMappings;
        
        $attributeMappingInstance->setCategory($attributeMapping['Category']);

        if(isset($attributeMapping['Attributes'])) {
            $attributeMappingInstance->setExternalAttribute($attributeMapping['Attributes']);
        }

        if(isset($attributeMapping['Recommended update'])) {
            $attributeMappingInstance->setInternalAttribute($attributeMapping['Recommended update']);
        }

        $this->entityManager->persist($attributeMappingInstance);
        $this->entityManager->flush();
    }
    public function getMappedAttributeCode(string $attribute, string $category)
    {
        $attributeMapping = $this->findOneBy(['category' => $category, 'externalAttribute' => $attribute]);
        if(!empty($attributeMapping)) {
            return $attributeMapping->getInternalAttribute();
        }

        return null;
    }
    //    /**
    //     * @return AttributeMappings[] Returns an array of AttributeMappings objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('a.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?AttributeMappings
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
