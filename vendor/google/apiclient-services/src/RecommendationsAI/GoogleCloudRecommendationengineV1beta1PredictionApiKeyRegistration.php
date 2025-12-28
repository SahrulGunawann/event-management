<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1PredictionApiKeyRegistration extends \Google\Model
{
  
  public $apiKey;

  
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1PredictionApiKeyRegistration::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1PredictionApiKeyRegistration');
