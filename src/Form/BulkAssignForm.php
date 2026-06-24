<?php
namespace BulkSiteItemSets\Form;

use Laminas\Form\Element;
use Laminas\Form\Form;
use Laminas\InputFilter\InputFilterProviderInterface;
use Omeka\Form\Element\Query;
use Omeka\Form\Element\SiteSelect;

class BulkAssignForm extends Form implements InputFilterProviderInterface
{
    public function __construct($name = 'bulk_assign', array $options = [])
    {
        parent::__construct($name, $options);
    }

    public function init(): void
    {
        $this->setAttribute('method', 'post');

        $this->add([
            'name' => 'site_id',
            'type' => SiteSelect::class,
            'options' => [
                'label' => 'Site', // @translate
                'empty_option' => 'Select a site', // @translate
            ],
            'attributes' => [
                'required' => true,
            ],
        ]);

        $this->add([
            'name' => 'source',
            'type' => Element\Radio::class,
            'options' => [
                'label' => 'Input source', // @translate
                'value_options' => [
                    'all' => 'All Item Sets', // @translate
                    'query' => 'Item Set search query', // @translate
                ],
            ],
            'attributes' => [
                'value' => 'all',
            ],
        ]);

        $this->add([
            'name' => 'item_set_query',
            'type' => Query::class,
            'options' => [
                'label' => 'Item Set query', // @translate
                'info' => 'Use Omeka’s standard query builder to select Item Sets.', // @translate
                'query_resource_type' => 'item_sets',
            ],
        ]);

        $this->add([
            'name' => 'mode',
            'type' => Element\Radio::class,
            'options' => [
                'label' => 'Mode', // @translate
                'value_options' => [
                    'append' => 'Append: keep existing Site Item Sets and add the specified Item Sets', // @translate
                    'replace' => 'Replace: replace the current Site Item Sets with the specified Item Sets', // @translate
                    'remove' => 'Remove: remove the specified Item Sets from the site', // @translate
                ],
            ],
            'attributes' => [
                'value' => 'append',
            ],
        ]);

        $this->add([
            'name' => 'dry_run',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => 'Dry run', // @translate
                'use_hidden_element' => true,
                'checked_value' => '1',
                'unchecked_value' => '0',
            ],
        ]);

        $this->add([
            'name' => 'bulk_assign_csrf',
            'type' => Element\Csrf::class,
        ]);
    }

    public function getInputFilterSpecification(): array
    {
        return [
            'site_id' => [
                'required' => true,
                'filters' => [
                    ['name' => 'ToInt'],
                ],
            ],
            'item_set_query' => [
                'required' => false,
                'filters' => [
                    ['name' => 'StringTrim'],
                ],
            ],
            'source' => [
                'required' => true,
                'validators' => [
                    [
                        'name' => 'InArray',
                        'options' => [
                            'haystack' => ['all', 'query'],
                        ],
                    ],
                ],
            ],
            'mode' => [
                'required' => true,
                'validators' => [
                    [
                        'name' => 'InArray',
                        'options' => [
                            'haystack' => ['append', 'replace', 'remove'],
                        ],
                    ],
                ],
            ],
            'dry_run' => [
                'required' => false,
            ],
        ];
    }
}
