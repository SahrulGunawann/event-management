<?php


namespace Google\Service\DomainsRDAP\Resource;

use Google\Service\DomainsRDAP\RdapResponse;


class Ip extends \Google\Service\Resource
{
  
  public function get($ipId, $ipId1, $optParams = [])
  {
    $params = ['ipId' => $ipId, 'ipId1' => $ipId1];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RdapResponse::class);
  }
}


class_alias(Ip::class, 'Google_Service_DomainsRDAP_Resource_Ip');
