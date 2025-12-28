<?php


namespace Google\Service\SQLAdmin\Resource;

use Google\Service\SQLAdmin\TiersListResponse;


class Tiers extends \Google\Service\Resource
{
  
  public function listTiers($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], TiersListResponse::class);
  }
}


class_alias(Tiers::class, 'Google_Service_SQLAdmin_Resource_Tiers');
