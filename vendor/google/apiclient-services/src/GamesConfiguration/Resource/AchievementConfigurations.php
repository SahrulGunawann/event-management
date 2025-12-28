<?php


namespace Google\Service\GamesConfiguration\Resource;

use Google\Service\GamesConfiguration\AchievementConfiguration;
use Google\Service\GamesConfiguration\AchievementConfigurationListResponse;


class AchievementConfigurations extends \Google\Service\Resource
{
  
  public function delete($achievementId, $optParams = [])
  {
    $params = ['achievementId' => $achievementId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($achievementId, $optParams = [])
  {
    $params = ['achievementId' => $achievementId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AchievementConfiguration::class);
  }
  
  public function insert($applicationId, AchievementConfiguration $postBody, $optParams = [])
  {
    $params = ['applicationId' => $applicationId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], AchievementConfiguration::class);
  }
  
  public function listAchievementConfigurations($applicationId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AchievementConfigurationListResponse::class);
  }
  
  public function update($achievementId, AchievementConfiguration $postBody, $optParams = [])
  {
    $params = ['achievementId' => $achievementId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], AchievementConfiguration::class);
  }
}


class_alias(AchievementConfigurations::class, 'Google_Service_GamesConfiguration_Resource_AchievementConfigurations');
