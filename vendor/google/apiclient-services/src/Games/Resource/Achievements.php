<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\AchievementIncrementResponse;
use Google\Service\Games\AchievementRevealResponse;
use Google\Service\Games\AchievementSetStepsAtLeastResponse;
use Google\Service\Games\AchievementUnlockResponse;
use Google\Service\Games\AchievementUpdateMultipleRequest;
use Google\Service\Games\AchievementUpdateMultipleResponse;
use Google\Service\Games\PlayerAchievementListResponse;


class Achievements extends \Google\Service\Resource
{
  
  public function increment($achievementId, $stepsToIncrement, $optParams = [])
  {
    $params = ['achievementId' => $achievementId, 'stepsToIncrement' => $stepsToIncrement];
    $params = array_merge($params, $optParams);
    return $this->call('increment', [$params], AchievementIncrementResponse::class);
  }
  
  public function listAchievements($playerId, $optParams = [])
  {
    $params = ['playerId' => $playerId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PlayerAchievementListResponse::class);
  }
  
  public function reveal($achievementId, $optParams = [])
  {
    $params = ['achievementId' => $achievementId];
    $params = array_merge($params, $optParams);
    return $this->call('reveal', [$params], AchievementRevealResponse::class);
  }
  
  public function setStepsAtLeast($achievementId, $steps, $optParams = [])
  {
    $params = ['achievementId' => $achievementId, 'steps' => $steps];
    $params = array_merge($params, $optParams);
    return $this->call('setStepsAtLeast', [$params], AchievementSetStepsAtLeastResponse::class);
  }
  
  public function unlock($achievementId, $optParams = [])
  {
    $params = ['achievementId' => $achievementId];
    $params = array_merge($params, $optParams);
    return $this->call('unlock', [$params], AchievementUnlockResponse::class);
  }
  
  public function updateMultiple(AchievementUpdateMultipleRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateMultiple', [$params], AchievementUpdateMultipleResponse::class);
  }
}


class_alias(Achievements::class, 'Google_Service_Games_Resource_Achievements');
