<?php
namespace BulkSiteItemSets\Service;

use Doctrine\ORM\EntityManager;
use Omeka\Entity\ItemSet;

class SiteItemSetPlanner
{
    private EntityManager $entityManager;

    public function __construct(EntityManager $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function existingItemSetIds(array $ids): array
    {
        $ids = $this->uniqueInts($ids);
        if (!$ids) {
            return [];
        }

        $repo = $this->entityManager->getRepository(ItemSet::class);
        $entities = $repo->findBy(['id' => $ids]);
        $existingSet = [];
        foreach ($entities as $entity) {
            $existingSet[(int) $entity->getId()] = true;
        }

        return array_values(array_filter(
            $ids,
            fn(int $id): bool => isset($existingSet[$id])
        ));
    }

    public function plan(array $currentIds, array $inputIds, string $mode): array
    {
        $currentIds = $this->uniqueInts($currentIds);
        $inputIds = $this->uniqueInts($inputIds);
        $inputSet = array_flip($inputIds);
        $currentSet = array_flip($currentIds);

        if ($mode === 'replace') {
            $finalIds = $inputIds;
        } elseif ($mode === 'remove') {
            $finalIds = array_values(array_filter(
                $currentIds,
                fn(int $id): bool => !isset($inputSet[$id])
            ));
        } else {
            $finalIds = $currentIds;
            foreach ($inputIds as $id) {
                if (!isset($currentSet[$id])) {
                    $finalIds[] = $id;
                }
            }
        }

        $finalSet = array_flip($finalIds);
        $added = array_values(array_filter(
            $finalIds,
            fn(int $id): bool => !isset($currentSet[$id])
        ));
        $removed = array_values(array_filter(
            $currentIds,
            fn(int $id): bool => !isset($finalSet[$id])
        ));

        return [
            'final_ids' => $finalIds,
            'added_ids' => $added,
            'removed_ids' => $removed,
        ];
    }

    public function siteItemSetPayload(array $ids): array
    {
        return [
            'o:site_item_set' => array_map(
                fn(int $id): array => ['o:item_set' => ['o:id' => $id]],
                $this->uniqueInts($ids)
            ),
        ];
    }

    private function uniqueInts(array $ids): array
    {
        $seen = [];
        $unique = [];
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id <= 0 || isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $unique[] = $id;
        }
        return $unique;
    }
}
