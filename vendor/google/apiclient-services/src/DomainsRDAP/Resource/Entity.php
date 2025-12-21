<?php


namespace Google\Service\DomainsRDAP\Resource;

use Google\Service\DomainsRDAP\RdapResponse;


class Entity extends \Google\Service\Resource
{
  
  public function get($entityId, $optParams = [])
  {
    $params = ['entityId' => $entityId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RdapResponse::class);
  }
}


class_alias(Entity::class, 'Google_Service_DomainsRDAP_Resource_Entity');
