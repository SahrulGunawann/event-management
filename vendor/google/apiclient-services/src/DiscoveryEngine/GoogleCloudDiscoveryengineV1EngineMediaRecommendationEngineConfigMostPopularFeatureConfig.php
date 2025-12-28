<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigMostPopularFeatureConfig extends \Google\Model
{
  
  public $timeWindowDays;

  
  public function setTimeWindowDays($timeWindowDays)
  {
    $this->timeWindowDays = $timeWindowDays;
  }
  
  public function getTimeWindowDays()
  {
    return $this->timeWindowDays;
  }
}


class_alias(GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigMostPopularFeatureConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigMostPopularFeatureConfig');
