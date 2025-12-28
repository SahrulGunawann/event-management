<?php


namespace Google\Service\DomainsRDAP\Resource;

use Google\Service\DomainsRDAP\HttpBody;
use Google\Service\DomainsRDAP\RdapResponse;


class V1 extends \Google\Service\Resource
{
  
  public function getDomains($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getDomains', [$params], RdapResponse::class);
  }
  
  public function getEntities($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getEntities', [$params], RdapResponse::class);
  }
  
  public function getHelp($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getHelp', [$params], HttpBody::class);
  }
  
  public function getIp($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getIp', [$params], HttpBody::class);
  }
  
  public function getNameservers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getNameservers', [$params], RdapResponse::class);
  }
}


class_alias(V1::class, 'Google_Service_DomainsRDAP_Resource_V1');
