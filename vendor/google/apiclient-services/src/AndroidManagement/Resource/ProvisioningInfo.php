<?php


namespace Google\Service\AndroidManagement\Resource;

use Google\Service\AndroidManagement\ProvisioningInfo as ProvisioningInfoModel;


class ProvisioningInfo extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ProvisioningInfoModel::class);
  }
}


class_alias(ProvisioningInfo::class, 'Google_Service_AndroidManagement_Resource_ProvisioningInfo');
