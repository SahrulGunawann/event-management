<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\ListItemNamesForUnmappedIdentityResponse;


class DebugIdentitysourcesItems extends \Google\Service\Resource
{
  
  public function listForunmappedidentity($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('listForunmappedidentity', [$params], ListItemNamesForUnmappedIdentityResponse::class);
  }
}


class_alias(DebugIdentitysourcesItems::class, 'Google_Service_CloudSearch_Resource_DebugIdentitysourcesItems');
