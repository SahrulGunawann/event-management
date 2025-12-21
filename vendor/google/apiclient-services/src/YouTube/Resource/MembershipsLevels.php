<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\MembershipsLevelListResponse;


class MembershipsLevels extends \Google\Service\Resource
{
  
  public function listMembershipsLevels($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], MembershipsLevelListResponse::class);
  }
}


class_alias(MembershipsLevels::class, 'Google_Service_YouTube_Resource_MembershipsLevels');
