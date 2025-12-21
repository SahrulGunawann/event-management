<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\AchievementDefinitionsListResponse;


class AchievementDefinitions extends \Google\Service\Resource
{
  
  public function listAchievementDefinitions($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AchievementDefinitionsListResponse::class);
  }
}


class_alias(AchievementDefinitions::class, 'Google_Service_Games_Resource_AchievementDefinitions');
