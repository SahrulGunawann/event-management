<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigEngineFeaturesConfig extends \Google\Model
{
  protected $mostPopularConfigType = GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigMostPopularFeatureConfig::class;
  protected $mostPopularConfigDataType = '';
  protected $recommendedForYouConfigType = GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigRecommendedForYouFeatureConfig::class;
  protected $recommendedForYouConfigDataType = '';

  
  public function setMostPopularConfig(GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigMostPopularFeatureConfig $mostPopularConfig)
  {
    $this->mostPopularConfig = $mostPopularConfig;
  }
  
  public function getMostPopularConfig()
  {
    return $this->mostPopularConfig;
  }
  
  public function setRecommendedForYouConfig(GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigRecommendedForYouFeatureConfig $recommendedForYouConfig)
  {
    $this->recommendedForYouConfig = $recommendedForYouConfig;
  }
  
  public function getRecommendedForYouConfig()
  {
    return $this->recommendedForYouConfig;
  }
}


class_alias(GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigEngineFeaturesConfig::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1EngineMediaRecommendationEngineConfigEngineFeaturesConfig');
