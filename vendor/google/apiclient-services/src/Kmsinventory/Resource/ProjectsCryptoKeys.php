<?php


namespace Google\Service\Kmsinventory\Resource;

use Google\Service\Kmsinventory\GoogleCloudKmsInventoryV1ListCryptoKeysResponse;


class ProjectsCryptoKeys extends \Google\Service\Resource
{
  
  public function listProjectsCryptoKeys($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudKmsInventoryV1ListCryptoKeysResponse::class);
  }
}


class_alias(ProjectsCryptoKeys::class, 'Google_Service_Kmsinventory_Resource_ProjectsCryptoKeys');
