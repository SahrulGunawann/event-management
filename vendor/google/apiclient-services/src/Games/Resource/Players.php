<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\GetMultipleApplicationPlayerIdsResponse;
use Google\Service\Games\Player;
use Google\Service\Games\PlayerListResponse;
use Google\Service\Games\ScopedPlayerIds;


class Players extends \Google\Service\Resource
{
  
  public function get($playerId, $optParams = [])
  {
    $params = ['playerId' => $playerId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Player::class);
  }
  
  public function getMultipleApplicationPlayerIds($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getMultipleApplicationPlayerIds', [$params], GetMultipleApplicationPlayerIdsResponse::class);
  }
  
  public function getScopedPlayerIds($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getScopedPlayerIds', [$params], ScopedPlayerIds::class);
  }
  
  public function listPlayers($collection, $optParams = [])
  {
    $params = ['collection' => $collection];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlayerListResponse::class);
  }
}


class_alias(Players::class, 'Google_Service_Games_Resource_Players');
