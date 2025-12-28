<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\ListUnmappedIdentitiesResponse;


class DebugIdentitysourcesUnmappedids extends \Google\Service\Resource
{
  
  public function listDebugIdentitysourcesUnmappedids($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUnmappedIdentitiesResponse::class);
  }
}


class_alias(DebugIdentitysourcesUnmappedids::class, 'Google_Service_CloudSearch_Resource_DebugIdentitysourcesUnmappedids');
