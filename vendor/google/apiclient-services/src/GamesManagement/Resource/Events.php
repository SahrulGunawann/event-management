<?php


namespace Google\Service\GamesManagement\Resource;

use Google\Service\GamesManagement\EventsResetMultipleForAllRequest;


class Events extends \Google\Service\Resource
{
  
  public function reset($eventId, $optParams = [])
  {
    $params = ['eventId' => $eventId];
    $params = array_merge($params, $optParams);
    return $this->call('reset', [$params]);
  }
  
  public function resetAll($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('resetAll', [$params]);
  }
  
  public function resetAllForAllPlayers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('resetAllForAllPlayers', [$params]);
  }
  
  public function resetForAllPlayers($eventId, $optParams = [])
  {
    $params = ['eventId' => $eventId];
    $params = array_merge($params, $optParams);
    return $this->call('resetForAllPlayers', [$params]);
  }
  
  public function resetMultipleForAllPlayers(EventsResetMultipleForAllRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetMultipleForAllPlayers', [$params]);
  }
}


class_alias(Events::class, 'Google_Service_GamesManagement_Resource_Events');
