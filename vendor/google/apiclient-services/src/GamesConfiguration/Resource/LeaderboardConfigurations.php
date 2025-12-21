<?php


namespace Google\Service\GamesConfiguration\Resource;

use Google\Service\GamesConfiguration\LeaderboardConfiguration;
use Google\Service\GamesConfiguration\LeaderboardConfigurationListResponse;


class LeaderboardConfigurations extends \Google\Service\Resource
{
  
  public function delete($leaderboardId, $optParams = [])
  {
    $params = ['leaderboardId' => $leaderboardId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($leaderboardId, $optParams = [])
  {
    $params = ['leaderboardId' => $leaderboardId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], LeaderboardConfiguration::class);
  }
  
  public function insert($applicationId, LeaderboardConfiguration $postBody, $optParams = [])
  {
    $params = ['applicationId' => $applicationId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], LeaderboardConfiguration::class);
  }
  
  public function listLeaderboardConfigurations($applicationId, $optParams = [])
  {
    $params = ['applicationId' => $applicationId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LeaderboardConfigurationListResponse::class);
  }
  
  public function update($leaderboardId, LeaderboardConfiguration $postBody, $optParams = [])
  {
    $params = ['leaderboardId' => $leaderboardId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], LeaderboardConfiguration::class);
  }
}


class_alias(LeaderboardConfigurations::class, 'Google_Service_GamesConfiguration_Resource_LeaderboardConfigurations');
