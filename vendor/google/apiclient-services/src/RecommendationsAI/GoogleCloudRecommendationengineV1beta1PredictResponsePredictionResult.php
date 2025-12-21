<?php


namespace Google\Service\RecommendationsAI;

class GoogleCloudRecommendationengineV1beta1PredictResponsePredictionResult extends \Google\Model
{
  
  public $id;
  
  public $itemMetadata;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setItemMetadata($itemMetadata)
  {
    $this->itemMetadata = $itemMetadata;
  }
  
  public function getItemMetadata()
  {
    return $this->itemMetadata;
  }
}


class_alias(GoogleCloudRecommendationengineV1beta1PredictResponsePredictionResult::class, 'Google_Service_RecommendationsAI_GoogleCloudRecommendationengineV1beta1PredictResponsePredictionResult');
