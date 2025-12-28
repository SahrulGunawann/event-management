<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\CustomDataSources;


class ManagementCustomDataSources extends \Google\Service\Resource
{
  
  public function listManagementCustomDataSources($accountId, $webPropertyId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'webPropertyId' => $webPropertyId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], CustomDataSources::class);
  }
}


class_alias(ManagementCustomDataSources::class, 'Google_Service_Analytics_Resource_ManagementCustomDataSources');
