<?php
namespace BulkSiteItemSets\Controller\Admin;

use BulkSiteItemSets\Form\BulkAssignForm;
use BulkSiteItemSets\Service\SiteItemSetPlanner;
use Laminas\Form\FormElementManager;
use Laminas\Log\Logger;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Omeka\Api\Manager as ApiManager;

class IndexController extends AbstractActionController
{
    private FormElementManager $formElementManager;
    private ApiManager $api;
    private SiteItemSetPlanner $planner;
    private Logger $logger;

    public function __construct(
        FormElementManager $formElementManager,
        ApiManager $api,
        SiteItemSetPlanner $planner,
        Logger $logger
    ) {
        $this->formElementManager = $formElementManager;
        $this->api = $api;
        $this->planner = $planner;
        $this->logger = $logger;
    }

    public function indexAction(): ViewModel
    {
        $form = $this->form();
        $report = null;

        if ($this->getRequest()->isPost()) {
            $form->setData($this->params()->fromPost());
            if ($form->isValid()) {
                $data = $form->getData();
                try {
                    $report = $this->buildReport($data);
                    if (empty($data['dry_run'])) {
                        $confirmForm = $this->form();
                        $confirmForm->setData($data);
                        $view = new ViewModel([
                            'formData' => $data,
                            'confirmForm' => $confirmForm,
                            'report' => $report,
                        ]);
                        $view->setTemplate('bulk-site-item-sets/admin/confirm');
                        return $view;
                    }
                } catch (\Throwable $e) {
                    $this->logger->error('Bulk Site Item Sets preview failed: ' . $e->getMessage());
                    $this->messenger()->addError('Could not prepare the update: ' . $e->getMessage());
                }
            } else {
                $this->messenger()->addError('Please review the form errors.');
            }
        }

        $view = new ViewModel([
            'form' => $form,
            'report' => $report,
        ]);
        $view->setTemplate('bulk-site-item-sets/admin/index');
        return $view;
    }

    public function confirmAction()
    {
        if (!$this->getRequest()->isPost()) {
            return $this->redirect()->toRoute('admin/bulk-site-item-sets');
        }

        $form = $this->form();
        $post = $this->params()->fromPost();
        $form->setData($post);
        if (!$form->isValid()) {
            $this->messenger()->addError('The confirmation form expired or was invalid. Please try again.');
            return $this->redirect()->toRoute('admin/bulk-site-item-sets');
        }

        $data = $form->getData();
        try {
            $report = $this->buildReport($data);
            $this->api->update(
                'sites',
                (int) $data['site_id'],
                $this->planner->siteItemSetPayload($report['final_ids']),
                [],
                ['isPartial' => true]
            );
            $this->messenger()->addSuccess(sprintf(
                'Bulk Site Item Sets complete. Added: %d. Removed: %d. Final count: %d.',
                count($report['added_ids']),
                count($report['removed_ids']),
                count($report['final_ids'])
            ));
        } catch (\Throwable $e) {
            $this->logger->error('Bulk Site Item Sets update failed: ' . $e->getMessage());
            $this->messenger()->addError('Update failed: ' . $e->getMessage());
        }

        return $this->redirect()->toRoute('admin/bulk-site-item-sets');
    }

    private function form(): BulkAssignForm
    {
        return $this->formElementManager->get(BulkAssignForm::class);
    }

    private function buildReport(array $data): array
    {
        $siteId = (int) ($data['site_id'] ?? 0);
        $mode = (string) ($data['mode'] ?? 'append');
        $source = (string) ($data['source'] ?? 'all');
        $site = $this->api->read('sites', $siteId)->getContent();
        $currentIds = $this->currentSiteItemSetIds($site);
        $parsed = $this->idsFromQuery($source === 'query' ? (string) ($data['item_set_query'] ?? '') : '');
        $existingIds = $this->planner->existingItemSetIds($parsed['unique_ids']);
        $missingIds = array_values(array_diff($parsed['unique_ids'], $existingIds));
        $plan = $this->planner->plan($currentIds, $existingIds, $mode);

        return [
            'site_id' => $siteId,
            'site_title' => method_exists($site, 'title') ? (string) $site->title() : ('Site #' . $siteId),
            'mode' => $mode,
            'source' => $source,
            'query_total' => $parsed['query_total'] ?? null,
            'current_count' => count($currentIds),
            'input_count' => $parsed['input_count'],
            'unique_count' => count($parsed['unique_ids']),
            'valid_count' => count($existingIds),
            'final_count' => count($plan['final_ids']),
            'missing_ids' => $missingIds,
            'added_ids' => $plan['added_ids'],
            'removed_ids' => $plan['removed_ids'],
            'final_ids' => $plan['final_ids'],
        ];
    }

    private function currentSiteItemSetIds($site): array
    {
        $ids = [];
        foreach ($site->siteItemSets() as $siteItemSet) {
            $itemSet = $siteItemSet->itemSet();
            if ($itemSet && method_exists($itemSet, 'id')) {
                $ids[] = (int) $itemSet->id();
            }
        }
        return $ids;
    }

    private function idsFromQuery(string $queryString): array
    {
        $queryString = trim($queryString);
        $queryString = preg_replace('/^\?/', '', $queryString) ?? $queryString;
        parse_str($queryString, $query);
        if (!is_array($query)) {
            $query = [];
        }
        unset($query['page'], $query['per_page'], $query['limit'], $query['offset']);

        $countResponse = $this->api->search('item_sets', ['limit' => 0] + $query);
        $total = (int) $countResponse->getTotalResults();
        $ids = [];
        $perPage = 100;
        $pages = (int) ceil($total / $perPage);

        for ($page = 1; $page <= $pages; $page++) {
            $response = $this->api->search('item_sets', $query + [
                'page' => $page,
                'per_page' => $perPage,
            ]);
            foreach ($response->getContent() as $itemSet) {
                if (method_exists($itemSet, 'id')) {
                    $ids[] = (int) $itemSet->id();
                }
            }
        }

        return [
            'input_count' => $total,
            'unique_ids' => array_values(array_unique($ids)),
            'query_total' => $total,
        ];
    }
}
