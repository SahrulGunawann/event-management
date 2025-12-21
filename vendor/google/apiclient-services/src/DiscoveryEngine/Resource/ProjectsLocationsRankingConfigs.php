<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1RankRequest;
use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1RankResponse;


class ProjectsLocationsRankingConfigs extends \Google\Service\Resource
{
  
  public function rank($rankingConfig, GoogleCloudDiscoveryengineV1RankRequest $postBody, $optParams = [])
  {
    $params = ['rankingConfig' => $rankingConfig, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('rank', [$params], GoogleCloudDiscoveryengineV1RankResponse::class);
  }
}


class_alias(ProjectsLocationsRankingConfigs::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsRankingConfigs');
