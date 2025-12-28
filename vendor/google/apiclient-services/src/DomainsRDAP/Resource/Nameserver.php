<?php


namespace Google\Service\DomainsRDAP\Resource;

use Google\Service\DomainsRDAP\RdapResponse;


class Nameserver extends \Google\Service\Resource
{
  
  public function get($nameserverId, $optParams = [])
  {
    $params = ['nameserverId' => $nameserverId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RdapResponse::class);
  }
}


class_alias(Nameserver::class, 'Google_Service_DomainsRDAP_Resource_Nameserver');
