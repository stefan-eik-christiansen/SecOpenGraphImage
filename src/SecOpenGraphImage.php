<?php declare(strict_types=1);

namespace Sec;

use Sec\Service\CustomFieldInstaller;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;

class SecOpenGraphImage extends Plugin
{
    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);

        $this->getCustomFieldInstaller()->install($installContext->getContext());
    }

    public function update(UpdateContext $updateContext): void
    {
        parent::update($updateContext);

        $this->getCustomFieldInstaller()->install($updateContext->getContext());
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        $this->getCustomFieldInstaller()->uninstall($uninstallContext->getContext());
    }

    private function getCustomFieldInstaller(): CustomFieldInstaller
    {
        $customFieldSetRepository = $this->container->get('custom_field_set.repository');

        if (!$customFieldSetRepository instanceof EntityRepository) {
            throw new \RuntimeException('The custom_field_set.repository service is unavailable.');
        }

        return new CustomFieldInstaller($customFieldSetRepository);
    }
}
