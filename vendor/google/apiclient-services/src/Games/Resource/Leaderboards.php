<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\Leaderboard;
use Google\Service\Games\LeaderboardListResponse;


class Leaderboards extends \Google\Service\Resource
{
  
  public function get($leaderboardId, $optParams = [])
  {
    $params = ['leaderboardId' => $leaderboardId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Leaderboard::class);
  }
  
  public function listLeaderboards($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], LeaderboardListResponse::class);
  }
}


class_alias(Leaderboards::class, 'Google_Service_Games_Resource_Leaderboards');
