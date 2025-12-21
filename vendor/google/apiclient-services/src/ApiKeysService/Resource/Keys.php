<?php


namespace Google\Service\ApiKeysService\Resource;

use Google\Service\ApiKeysService\V2LookupKeyResponse;


class Keys extends \Google\Service\Resource
{
  
  public function lookupKey($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('lookupKey', [$params], V2LookupKeyResponse::class);
  }
}


class_alias(Keys::class, 'Google_Service_ApiKeysService_Resource_Keys');
