<?php


namespace Google\Service\GamesManagement\Resource;

use Google\Service\GamesManagement\PlayerScoreResetAllResponse;
use Google\Service\GamesManagement\PlayerScoreResetResponse;
use Google\Service\GamesManagement\ScoresResetMultipleForAllRequest;


class Scores extends \Google\Service\Resource
{
  
  public function reset($leaderboardId, $optParams = [])
  {
    $params = ['leaderboardId' => $leaderboardId];
    $params = array_merge($params, $optParams);
    return $this->call('reset', [$params], PlayerScoreResetResponse::class);
  }
  
  public function resetAll($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('resetAll', [$params], PlayerScoreResetAllResponse::class);
  }
  
  public function resetAllForAllPlayers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('resetAllForAllPlayers', [$params]);
  }
  
  public function resetForAllPlayers($leaderboardId, $optParams = [])
  {
    $params = ['leaderboardId' => $leaderboardId];
    $params = array_merge($params, $optParams);
    return $this->call('resetForAllPlayers', [$params]);
  }
  
  public function resetMultipleForAllPlayers(ScoresResetMultipleForAllRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetMultipleForAllPlayers', [$params]);
  }
}


class_alias(Scores::class, 'Google_Service_GamesManagement_Resource_Scores');
