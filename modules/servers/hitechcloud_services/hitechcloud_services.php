<?php

/**
 * HiTechCloud Other HiTechCloud services (generic) — WHMCS provisioning module (hitechcloud_services).
 *
 * Resells HiTechCloud Other HiTechCloud services (generic) through the User API. Requires the core addon
 * (modules/addons/hitechcloud, repository hitechcloud-whmcs-core): it holds the API client,
 * the encrypted token, logging, product import and the daily sync.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

const HITECHCLOUD_SERVICES_CORE_MISSING = 'HiTechCloud core addon is not installed: install hitechcloud-whmcs-core into modules/addons/hitechcloud first.';

function hitechcloud_services_core(): ?\HiTechCloud\Reseller\Whmcs\ServerModule
{
    static $module = null;
    if ($module === null) {
        $bootstrap = (defined('ROOTDIR') ? ROOTDIR : dirname(__DIR__, 3)) . '/modules/addons/hitechcloud/bootstrap.php';
        if (!is_file($bootstrap)) {
            return null;
        }
        require_once $bootstrap;
        require_once __DIR__ . '/lib/ServicesGroup.php';
        $module = hitechcloud_reseller_server_module(new \HiTechCloud\Reseller\Group\ServicesGroup());
    }

    return $module;
}

/** @return array<string, mixed> */
function hitechcloud_services_MetaData(): array
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->metaData() : ['DisplayName' => 'HiTechCloud Other HiTechCloud services (generic) (core missing)', 'APIVersion' => '1.1', 'RequiresServer' => false];
}

/** @return array<string, array<string, mixed>> */
function hitechcloud_services_ConfigOptions(): array
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->configOptions() : ['Core' => ['Type' => 'text', 'Description' => HITECHCLOUD_SERVICES_CORE_MISSING]];
}

/**
 * @param array<string, mixed> $params
 * @return array<int|string, string>
 */
function hitechcloud_services_ProductLoader(array $params): array
{
    $m = hitechcloud_services_core();
    if ($m === null) {
        throw new \RuntimeException(HITECHCLOUD_SERVICES_CORE_MISSING);
    }

    return $m->productLoader($params);
}

/**
 * @param array<string, mixed> $params
 * @return array{success: bool, error?: string}
 */
function hitechcloud_services_TestConnection(array $params): array
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->testConnection($params) : ['success' => false, 'error' => HITECHCLOUD_SERVICES_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_services_CreateAccount(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->create($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_services_SuspendAccount(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->suspend($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_services_UnsuspendAccount(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->unsuspend($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_services_TerminateAccount(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->terminate($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_services_ChangePackage(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->changePackage($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/** @param array<string, mixed> $params */
function hitechcloud_services_Renew(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->renew($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, string>
 */
function hitechcloud_services_AdminServicesTabFields(array $params): array
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->adminServicesTabFields($params) : ['HiTechCloud' => HITECHCLOUD_SERVICES_CORE_MISSING];
}

/** @param array<string, mixed> $params */
function hitechcloud_services_AdminServicesTabFieldsSave(array $params): void
{
    $m = hitechcloud_services_core();
    if ($m !== null) {
        $m->adminServicesTabFieldsSave($params);
    }
}

/** @return array<string, string> */
function hitechcloud_services_AdminCustomButtonArray(): array
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->adminButtons() : [];
}

/** @param array<string, mixed> $params */
function hitechcloud_services_syncnow(array $params): string
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->syncNow($params) : HITECHCLOUD_SERVICES_CORE_MISSING;
}

/**
 * @param array<string, mixed> $params
 * @return array<string, mixed>
 */
function hitechcloud_services_ClientArea(array $params): array
{
    $m = hitechcloud_services_core();

    return $m !== null ? $m->clientArea($params) : ['templatefile' => 'templates/clientarea', 'vars' => ['hc_error' => HITECHCLOUD_SERVICES_CORE_MISSING, 'hc_actions' => [], 'hc_sections' => [], 'hc_result' => null]];
}

