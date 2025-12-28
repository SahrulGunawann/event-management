<?php


namespace Google\Service\GamesManagement\Resource;

use Google\Service\GamesManagement\AchievementResetAllResponse;
use Google\Service\GamesManagement\AchievementResetMultipleForAllRequest;
use Google\Service\GamesManagement\AchievementResetResponse;


class Achievements extends \Google\Service\Resource
{
  
  public function reset($achievementId, $optParams = [])
  {
    $params = ['achievementId' => $achievementId];
    $params = array_merge($params, $optParams);
    return $this->call('reset', [$params], AchievementResetResponse::class);
  }
  
  public function resetAll($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('resetAll', [$params], AchievementResetAllResponse::class);
  }
  
  public function resetAllForAllPlayers($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('resetAllForAllPlayers', [$params]);
  }
  
  public function resetForAllPlayers($achievementId, $optParams = [])
  {
    $params = ['achievementId' => $achievementId];
    $params = array_merge($params, $optParams);
    return $this->call('resetForAllPlayers', [$params]);
  }
  
  public function resetMultipleForAllPlayers(AchievementResetMultipleForAllRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resetMultipleForAllPlayers', [$params]);
  }
}


class_alias(Achievements::class, 'Google_Service_GamesManagement_Resource_Achievements');
