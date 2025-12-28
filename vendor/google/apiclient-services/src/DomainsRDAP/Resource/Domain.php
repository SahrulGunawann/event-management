<?php


namespace Google\Service\DomainsRDAP\Resource;

use Google\Service\DomainsRDAP\HttpBody;


class Domain extends \Google\Service\Resource
{
  
  public function get($domainName, $optParams = [])
  {
    $params = ['domainName' => $domainName];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], HttpBody::class);
  }
}


class_alias(Domain::class, 'Google_Service_DomainsRDAP_Resource_Domain');
