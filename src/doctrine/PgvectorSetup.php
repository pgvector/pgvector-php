<?php

namespace Pgvector\Doctrine;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\Type;
use Doctrine\ORM\Configuration;
use Doctrine\ORM\EntityManager;

class PgvectorSetup
{
    public static function registerTypes(EntityManager $entityManager): void
    {
        self::addTypes();
        self::registerTypeMapping($entityManager->getConnection()->getDatabasePlatform());
        self::addFunctions($entityManager->getConfiguration());
    }

    private static function addTypes(): void
    {
        $types = [
            'vector' => VectorType::class,
            'halfvec' => HalfVectorType::class,
            'bit' => BitType::class,
            'sparsevec' => SparseVectorType::class,
        ];

        $registry = Type::getTypeRegistry();
        foreach ($types as $name => $class) {
            if ($registry->has($name) && $registry->get($name)::class === $class) {
                continue;
            }
            Type::addType($name, $class);
        }
    }

    private static function registerTypeMapping(AbstractPlatform $platform): void
    {
        $platform->registerDoctrineTypeMapping('vector', 'vector');
        $platform->registerDoctrineTypeMapping('halfvec', 'halfvec');
        $platform->registerDoctrineTypeMapping('bit', 'bit');
        $platform->registerDoctrineTypeMapping('sparsevec', 'sparsevec');
    }

    private static function addFunctions(Configuration $config): void
    {
        $config->addCustomNumericFunction('l2_distance', 'Pgvector\Doctrine\L2Distance');
        $config->addCustomNumericFunction('max_inner_product', 'Pgvector\Doctrine\MaxInnerProduct');
        $config->addCustomNumericFunction('cosine_distance', 'Pgvector\Doctrine\CosineDistance');
        $config->addCustomNumericFunction('l1_distance', 'Pgvector\Doctrine\L1Distance');
        $config->addCustomNumericFunction('hamming_distance', 'Pgvector\Doctrine\HammingDistance');
        $config->addCustomNumericFunction('jaccard_distance', 'Pgvector\Doctrine\JaccardDistance');
    }
}
