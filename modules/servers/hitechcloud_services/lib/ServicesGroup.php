<?php

declare(strict_types=1);

namespace HiTechCloud\Reseller\Group;

use HiTechCloud\Reseller\ServiceGroup;

/**
 * Every product that is ordered and managed through the generic User API service routes
 * (order, details, renew, cancel, upgrade request) but has no product-specific operations API
 * yet: networking (Load Balancer, vCDN, VPN, InterConnect …), security (vWAF, vCWAF …),
 * monitoring, containers (vKS, vCR, vMKS), managed databases (vDB …), AI/ML platforms,
 * Microsoft 365 / Google Workspace, backup/DR, eSign/eContract and similar.
 * The service page shows the upstream record; nothing is pretended beyond it.
 */
final class ServicesGroup extends ServiceGroup
{
    public function slug(): string
    {
        return 'services';
    }

    public function title(): array
    {
        return self::t('Dịch vụ HiTechCloud (quản lý chung)', 'HiTechCloud services (generic)');
    }

    public function actions(): array
    {
        return [];
    }
}
