<?php
namespace BulkSiteItemSets;

use BulkSiteItemSets\Controller\Admin\IndexController;
use BulkSiteItemSets\Form\BulkAssignForm;
use BulkSiteItemSets\Service\Controller\Admin\IndexControllerFactory;
use BulkSiteItemSets\Service\SiteItemSetPlanner;
use Psr\Container\ContainerInterface;

return [
    'translator' => [
        'translation_file_patterns' => [
            [
                'type' => 'phparray',
                'base_dir' => __DIR__ . '/../language',
                'pattern' => '%s.php',
                'text_domain' => null,
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            IndexController::class => IndexControllerFactory::class,
        ],
    ],
    'form_elements' => [
        'invokables' => [
            BulkAssignForm::class => BulkAssignForm::class,
        ],
    ],
    'service_manager' => [
        'factories' => [
            SiteItemSetPlanner::class => function (ContainerInterface $services) {
                return new SiteItemSetPlanner($services->get('Omeka\EntityManager'));
            },
        ],
    ],
    'router' => [
        'routes' => [
            'admin' => [
                'child_routes' => [
                    'bulk-site-item-sets' => [
                        'type' => 'Literal',
                        'options' => [
                            'route' => '/bulk-site-item-sets',
                            'defaults' => [
                                '__NAMESPACE__' => 'BulkSiteItemSets\Controller\Admin',
                                'controller' => IndexController::class,
                                'action' => 'index',
                                '__ADMIN__' => true,
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'confirm' => [
                                'type' => 'Literal',
                                'options' => [
                                    'route' => '/confirm',
                                    'defaults' => [
                                        'controller' => IndexController::class,
                                        'action' => 'confirm',
                                        '__ADMIN__' => true,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'navigation' => [
        'AdminModule' => [
            'bulk-site-item-sets' => [
                'label' => 'Bulk Site Item Sets', // @translate
                'route' => 'admin/bulk-site-item-sets',
                'resource' => IndexController::class,
            ],
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            __DIR__ . '/../view',
        ],
    ],
];
