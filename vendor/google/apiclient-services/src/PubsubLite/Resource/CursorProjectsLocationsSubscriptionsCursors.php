<?php


namespace Google\Service\PubsubLite\Resource;

use Google\Service\PubsubLite\ListPartitionCursorsResponse;


class CursorProjectsLocationsSubscriptionsCursors extends \Google\Service\Resource
{
  
  public function listCursorProjectsLocationsSubscriptionsCursors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPartitionCursorsResponse::class);
  }
}


class_alias(CursorProjectsLocationsSubscriptionsCursors::class, 'Google_Service_PubsubLite_Resource_CursorProjectsLocationsSubscriptionsCursors');
