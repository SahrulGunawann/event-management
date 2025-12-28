<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\GoogleChecksReportV1alphaListReportsResponse;
use Google\Service\ChecksService\GoogleChecksReportV1alphaReport;


class AccountsAppsReports extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleChecksReportV1alphaReport::class);
  }
  
  public function listAccountsAppsReports($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleChecksReportV1alphaListReportsResponse::class);
  }
}


class_alias(AccountsAppsReports::class, 'Google_Service_ChecksService_Resource_AccountsAppsReports');
