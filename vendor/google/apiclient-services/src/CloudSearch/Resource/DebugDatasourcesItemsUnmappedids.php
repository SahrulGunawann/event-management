<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\ListUnmappedIdentitiesResponse;


class DebugDatasourcesItemsUnmappedids extends \Google\Service\Resource
{
  
  public function listDebugDatasourcesItemsUnmappedids($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUnmappedIdentitiesResponse::class);
  }
}


class_alias(DebugDatasourcesItemsUnmappedids::class, 'Google_Service_CloudSearch_Resource_DebugDatasourcesItemsUnmappedids');
