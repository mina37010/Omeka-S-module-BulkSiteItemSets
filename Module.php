<?php
namespace BulkSiteItemSets;

use BulkSiteItemSets\Controller\Admin\IndexController;
use Laminas\Mvc\MvcEvent;
use Omeka\Module\AbstractModule;

class Module extends AbstractModule
{
    public function getConfig(): array
    {
        return include __DIR__ . '/config/module.config.php';
    }

    public function onBootstrap(MvcEvent $event): void
    {
        $acl = $event->getApplication()->getServiceManager()->get('Omeka\Acl');
        if (!$acl->hasResource(IndexController::class)) {
            $acl->addResource(IndexController::class);
        }
        $acl->allow(['global_admin', 'site_admin'], IndexController::class);
    }
}
