<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\ManagedConfigurationsSettingsListResponse;


class Managedconfigurationssettings extends \Google\Service\Resource
{
  
  public function listManagedconfigurationssettings($enterpriseId, $productId, $optParams = [])
  {
    $params = ['enterpriseId' => $enterpriseId, 'productId' => $productId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ManagedConfigurationsSettingsListResponse::class);
  }
}


class_alias(Managedconfigurationssettings::class, 'Google_Service_AndroidEnterprise_Resource_Managedconfigurationssettings');
