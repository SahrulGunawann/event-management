<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1ListPredictionApiKeyRegistrationsResponse extends \Google\Collection
{
  protected $collection_key = 'predictionApiKeyRegistrations';
  
  public $nextPageToken;
  protected $predictionApiKeyRegistrationsType = GoogleCloudRecommendationengineV1beta1PredictionApiKeyRegistration::class;
  protected $predictionApiKeyRegistrationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPredictionApiKeyRegistrations($predictionApiKeyRegistrations)
  {
    $this->predictionApiKeyRegistrations = $predictionApiKeyRegistrations;
  }
  
  public function getPredictionApiKeyRegistrations()
  {
    return $this->predictionApiKeyRegistrations;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1ListPredictionApiKeyRegistrationsResponse::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1ListPredictionApiKeyRegistrationsResponse');
