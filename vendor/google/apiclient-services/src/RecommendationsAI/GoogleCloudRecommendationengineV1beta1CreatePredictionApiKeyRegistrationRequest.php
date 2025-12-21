<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1CreatePredictionApiKeyRegistrationRequest extends \Google\Model
{
  protected $predictionApiKeyRegistrationType = GoogleCloudRecommendationengineV1beta1PredictionApiKeyRegistration::class;
  protected $predictionApiKeyRegistrationDataType = '';

  
  public function setPredictionApiKeyRegistration(GoogleCloudRecommendationengineV1beta1PredictionApiKeyRegistration $predictionApiKeyRegistration)
  {
    $this->predictionApiKeyRegistration = $predictionApiKeyRegistration;
  }
  
  public function getPredictionApiKeyRegistration()
  {
    return $this->predictionApiKeyRegistration;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1CreatePredictionApiKeyRegistrationRequest::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1CreatePredictionApiKeyRegistrationRequest');
