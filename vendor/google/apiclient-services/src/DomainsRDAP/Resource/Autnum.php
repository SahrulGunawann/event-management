<?php


namespace Google\Service\DomainsRDAP\Resource;

use Google\Service\DomainsRDAP\RdapResponse;


class Autnum extends \Google\Service\Resource
{
  
  public function get($autnumId, $optParams = [])
  {
    $params = ['autnumId' => $autnumId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RdapResponse::class);
  }
}


class_alias(Autnum::class, 'Google_Service_DomainsRDAP_Resource_Autnum');
