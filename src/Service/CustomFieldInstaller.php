<?php declare(strict_types=1);

namespace Sec\Service;

use Shopware\Core\Defaults;
use Shopware\Core\Framework\Context;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\CustomField\Aggregate\CustomFieldSet\CustomFieldSetEntity;
use Shopware\Core\System\CustomField\CustomFieldTypes;

class CustomFieldInstaller
{
    public const FIELD_NAME = 'sec_open_graph_image_media';
    public const SET_NAME = 'sec_open_graph_properties';

    public function __construct(
        private readonly EntityRepository $customFieldSetRepository
    ) {
    }

    public function install(Context $context): void
    {
        $criteria = (new Criteria())
            ->addAssociation('customFields')
            ->addAssociation('relations')
            ->addFilter(new EqualsFilter('name', self::SET_NAME));

        /** @var CustomFieldSetEntity|null $existingSet */
        $existingSet = $this->customFieldSetRepository->search($criteria, $context)->first();

        $this->customFieldSetRepository->upsert([
            [
                'id' => $existingSet?->getId() ?? Uuid::randomHex(),
                'name' => self::SET_NAME,
                'active' => true,
                'global' => true,
                'position' => 1,
                'config' => [
                    'label' => [
                        'de-DE' => 'Open Graph Eigenschaften',
                        'en-GB' => 'Open Graph properties',
                        Defaults::LANGUAGE_SYSTEM => 'Open Graph Eigenschaften',
                    ],
                ],
                'relations' => [
                    [
                        'id' => $this->getRelationId($existingSet),
                        'entityName' => 'landing_page',
                    ],
                ],
                'customFields' => [
                    [
                        'id' => $this->getCustomFieldId($existingSet),
                        'name' => self::FIELD_NAME,
                        'type' => CustomFieldTypes::MEDIA,
                        'config' => [
                            'componentName' => 'sw-media-field',
                            'customFieldPosition' => 1,
                            'customFieldType' => CustomFieldTypes::MEDIA,
                            'label' => [
                                'de-DE' => 'Open Graph Vorschaubild ( og:image )',
                                'en-GB' => 'Open Graph preview image ( og:image )',
                                Defaults::LANGUAGE_SYSTEM => 'Open Graph Vorschaubild ( og:image )',
                            ],
                        ],
                    ],
                ],
            ],
        ], $context);
    }

    public function uninstall(Context $context): void
    {
        $criteria = (new Criteria())
            ->addFilter(new EqualsFilter('name', self::SET_NAME));

        $setId = $this->customFieldSetRepository->searchIds($criteria, $context)->firstId();

        if ($setId === null) {
            return;
        }

        $this->customFieldSetRepository->delete([
            ['id' => $setId],
        ], $context);
    }

    private function getCustomFieldId(?CustomFieldSetEntity $customFieldSet): string
    {
        if ($customFieldSet !== null) {
            foreach ($customFieldSet->getCustomFields() ?? [] as $customField) {
                if ($customField->getName() === self::FIELD_NAME) {
                    return $customField->getId();
                }
            }
        }

        return Uuid::randomHex();
    }

    private function getRelationId(?CustomFieldSetEntity $customFieldSet): string
    {
        if ($customFieldSet !== null) {
            foreach ($customFieldSet->getRelations() ?? [] as $relation) {
                if ($relation->getEntityName() === 'landing_page') {
                    return $relation->getId();
                }
            }
        }

        return Uuid::randomHex();
    }
}
