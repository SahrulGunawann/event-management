<?php


namespace Google\Service\GamesManagement\Resource;


class Players extends \Google\Service\Resource
{
  
  public function hide($applicationId, $playerId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId, 'playerId' => $playerId];
    $params = array_merge($params, $optParams);
    return $this->call('hide', [$params]);
  }
  
  public function unhide($applicationId, $playerId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId, 'playerId' => $playerId];
    $params = array_merge($params, $optParams);
    return $this->call('unhide', [$params]);
  }
}


class_alias(Players::class, 'Google_Service_GamesManagement_Resource_Players');
