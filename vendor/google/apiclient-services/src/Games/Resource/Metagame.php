<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\CategoryListResponse;
use Google\Service\Games\MetagameConfig;


class Metagame extends \Google\Service\Resource
{
  
  public function getMetagameConfig($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getMetagameConfig', [$params], MetagameConfig::class);
  }
  
  public function listCategoriesByPlayer($playerId, $collection, $optParams = [])
  {
    $params = ['playerId' => $playerId, 'collection' => $collection];
    $params = array_merge($params, $optParams);
    return $this->call('listCategoriesByPlayer', [$params], CategoryListResponse::class);
  }
}


class_alias(Metagame::class, 'Google_Service_Games_Resource_Metagame');
