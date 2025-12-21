<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1alphaTuningMetadata extends \Google\Model
{
  
  public $recommendationModel;

  
  public function setRecommendationModel($recommendationModel)
  {
    $this->recommendationModel = $recommendationModel;
  }
  
  public function getRecommendationModel()
  {
    return $this->recommendationModel;
  }
}


class_alias(GoogleCloudRecommendationengineV1alphaTuningMetadata::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1alphaTuningMetadata');
