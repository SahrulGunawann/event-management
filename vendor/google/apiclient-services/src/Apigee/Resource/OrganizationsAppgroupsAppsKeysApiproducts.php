<?php


namespace Google\Service\Apigee\Resource;

use Google\Service\Apigee\GoogleCloudApigeeV1AppGroupAppKey;
use Google\Service\Apigee\GoogleProtobufEmpty;


class OrganizationsAppgroupsAppsKeysApiproducts extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleCloudApigeeV1AppGroupAppKey::class);
  }
  
  public function updateAppGroupAppKeyApiProduct($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('updateAppGroupAppKeyApiProduct', [$params], GoogleProtobufEmpty::class);
  }
}


class_alias(OrganizationsAppgroupsAppsKeysApiproducts::class, 'Google_Service_Apigee_Resource_OrganizationsAppgroupsAppsKeysApiproducts');
