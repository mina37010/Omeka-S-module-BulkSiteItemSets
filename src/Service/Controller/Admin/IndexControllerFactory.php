<?php
namespace BulkSiteItemSets\Service\Controller\Admin;

use BulkSiteItemSets\Controller\Admin\IndexController;
use BulkSiteItemSets\Service\SiteItemSetPlanner;
use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class IndexControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, array $options = null): IndexController
    {
        return new IndexController(
            $services->get('FormElementManager'),
            $services->get('Omeka\ApiManager'),
            $services->get(SiteItemSetPlanner::class),
            $services->get('Omeka\Logger')
        );
    }
}
