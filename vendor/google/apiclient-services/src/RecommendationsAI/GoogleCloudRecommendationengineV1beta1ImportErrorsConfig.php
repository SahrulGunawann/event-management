<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ImportErrorsConfig extends \Google\Model
{
  
  public $gcsPrefix;

  
  public function setGcsPrefix($gcsPrefix)
  {
    $this->gcsPrefix = $gcsPrefix;
  }
  
  public function getGcsPrefix()
  {
    return $this->gcsPrefix;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ImportErrorsConfig::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ImportErrorsConfig');
